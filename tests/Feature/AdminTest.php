<?php

namespace Tests\Feature;

use App\Models\AuditRequest;
use App\Models\QuoteRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['pav.admin_password' => 'segreta']);
    }

    private function audit(): AuditRequest
    {
        return AuditRequest::create([
            'business_type' => 'ecommerce',
            'monthly_spend' => array_key_first(config('pav.spend_ranges')),
            'name' => 'Mario Rossi',
            'email' => 'mario@example.com',
            'website' => 'negozio.it',
            'problem' => 'ROAS in calo',
        ]);
    }

    private function quote(): QuoteRequest
    {
        return QuoteRequest::create([
            'project_type' => array_key_first(config('pav.project_types')),
            'name' => 'Giulia Bianchi',
            'email' => 'giulia@example.com',
            'website' => null,
            'description' => 'Vorrei un sito nuovo per il mio studio.',
        ]);
    }

    public function test_without_password_the_admin_does_not_exist(): void
    {
        config(['pav.admin_password' => null]);

        $this->get('/admin')->assertNotFound();
        $this->get('/admin/accesso')->assertNotFound();
        $this->post('/admin/accesso', ['password' => ''])->assertNotFound();
    }

    public function test_guests_are_sent_to_the_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/accesso');
        $this->get('/admin/accesso')->assertOk()->assertSee('Password');
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->from('/admin/accesso')
            ->post('/admin/accesso', ['password' => 'sbagliata'])
            ->assertRedirect('/admin/accesso')
            ->assertSessionHasErrors('password');

        $this->get('/admin')->assertRedirect('/admin/accesso');
    }

    public function test_admin_can_read_audit_and_quote_requests(): void
    {
        $audit = $this->audit();
        $quote = $this->quote();

        $this->post('/admin/accesso', ['password' => 'segreta'])->assertRedirect('/admin');

        $this->get('/admin')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('Mario Rossi')
            ->assertSee('negozio.it');

        $this->get('/admin?tipo=preventivi')->assertOk()->assertSee('Giulia Bianchi');

        $this->get('/admin/audit/'.$audit->id)->assertOk()->assertSee('ROAS in calo');
        $this->get('/admin/preventivi/'.$quote->id)->assertOk()->assertSee('Vorrei un sito nuovo');
    }

    public function test_logout_closes_the_session(): void
    {
        $this->post('/admin/accesso', ['password' => 'segreta']);
        $this->post('/admin/esci')->assertRedirect('/admin/accesso');
        $this->get('/admin')->assertRedirect('/admin/accesso');
    }
}
