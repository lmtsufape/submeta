<?php

use Illuminate\Http\Request;

// Lido pelo middleware App\Http\Middleware\TrustProxies (fideloper/proxy) quando $proxies está vazio.
return [

    /*
     * Proxies confiáveis: IPs separados por vírgula ou "*".
     * Na homologação (lmtstestes) é o IP do proxy HTTPS da STI, para o Laravel gerar URLs com https.
     */
    'proxies' => env('TRUSTED_PROXIES'),

    'headers' => Request::HEADER_X_FORWARDED_ALL,

];
