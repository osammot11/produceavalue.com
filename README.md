# produceavalue.com

Sito di Produce a Value, agenzia di performance marketing per e-commerce e lead generation.

Laravel con viste Blade, CSS e JavaScript senza build (`public/css/app.css`, `public/js/app.js`).
I contenuti (servizi, casi cliente) stanno in `config/pav.php`.

## Avvio in locale

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

In locale `/varianti` elenca le varianti estetiche della home usate per scegliere lo stile.

## Richieste ricevute

Le richieste dei moduli Audit e Preventivo si leggono su `/admin`.
La pagina esiste solo se nel `.env` è impostata `PAV_ADMIN_PASSWORD`; senza, risponde 404.
