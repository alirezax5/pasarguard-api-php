<?php

namespace Pasarguard\Api\Endpoints;

use Pasarguard\Api\Http\HttpClient;

abstract class Endpoint
{
    public function __construct(
        protected HttpClient $client
    ) {
    }
}
