<?php

namespace Tests\Feature;

use App\Services\MetaConversions;
use App\Support\Consent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TrackingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.meta.pixel_id' => '519510508752584',
            'services.meta.capi_token' => 'token-di-prova',
            'services.meta.test_event_code' => null,
        ]);
        Http::fake(['graph.facebook.com/*' => Http::response(['events_received' => 1])]);
    }

    private function consent(bool $marketing): static
    {
        return $this->withUnencryptedCookie(Consent::COOKIE, implode('.', [Consent::VERSION, (int) $marketing, now()->getTimestamp()]));
    }

    private function auditData(): array
    {
        return [
            'business_type' => array_key_first(config('pav.business_types')),
            'monthly_spend' => array_key_first(config('pav.spend_ranges')),
            'name' => 'Mario Rossi',
            'email' => ' Mario.Rossi@Example.com ',
            'website' => 'https://example.com',
            'privacy' => '1',
        ];
    }

    public function test_sitemap_lists_public_pages_and_services(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<loc>'.route('home').'</loc>', false);
        $response->assertSee('<loc>'.route('cookie').'</loc>', false);
        foreach (array_keys(config('pav.services')) as $slug) {
            $response->assertSee('<loc>'.route('servizi.show', $slug).'</loc>', false);
        }
    }

    public function test_pages_use_local_fonts_and_show_banner(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('fonts.googleapis.com')
            ->assertSee('css/fonts.css')
            ->assertSee('data-consent', false)
            ->assertSee('data-pixel="519510508752584"', false);

        $this->get('/cookie')->assertOk()->assertSee('_fbp');
    }

    public function test_without_pixel_id_nothing_is_printed(): void
    {
        config(['services.meta.pixel_id' => null]);

        $this->get('/')->assertOk()->assertDontSee('data-pixel', false);
    }

    public function test_no_capi_without_consent(): void
    {
        $this->get('/')->assertOk();
        $this->consent(false)->get('/')->assertOk();
        $this->post('/audit', $this->auditData())->assertRedirect('/audit');

        Http::assertNothingSent();
    }

    public function test_page_view_is_sent_with_the_same_event_id_as_the_pixel(): void
    {
        $html = $this->consent(true)->get('/')->assertOk()->getContent();
        preg_match('/data-pixel-view="([^"]+)"/', $html, $m);

        Http::assertSent(fn (Request $r) => str_contains($r->url(), '/519510508752584/events')
            && $r['data'][0]['event_name'] === 'PageView'
            && $r['data'][0]['event_id'] === $m[1]
            && $r['data'][0]['action_source'] === 'website');
    }

    public function test_lead_is_sent_with_hashed_data_and_deduplicated(): void
    {
        $this->consent(true)->post('/audit', $this->auditData())
            ->assertRedirect('/audit')
            ->assertSessionHas('meta_lead_id');

        $leadId = session('meta_lead_id');

        Http::assertSent(function (Request $r) use ($leadId) {
            $event = $r['data'][0];

            return $event['event_name'] === 'Lead'
                && $event['event_id'] === $leadId
                && $event['user_data']['em'] === [hash('sha256', 'mario.rossi@example.com')]
                && $event['user_data']['fn'] === [MetaConversions::hash('Mario')]
                && $event['user_data']['ln'] === [MetaConversions::hash('Rossi')]
                && ! str_contains(json_encode($event), 'Mario');
        });

        $this->consent(true)->withSession(['meta_lead_id' => $leadId])->get('/audit')
            ->assertSee('data-pixel-lead="'.$leadId.'"', false);
    }

    public function test_expired_or_old_version_consent_counts_as_no_consent(): void
    {
        $this->withUnencryptedCookie(Consent::COOKIE, Consent::VERSION.'.1.'.now()->subDays(Consent::DAYS + 1)->getTimestamp())
            ->get('/')->assertOk();
        $this->withUnencryptedCookie(Consent::COOKIE, (Consent::VERSION + 1).'.1.'.now()->getTimestamp())
            ->get('/')->assertOk();

        Http::assertNothingSent();
    }
}
