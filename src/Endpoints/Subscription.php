<?php

namespace Pasarguard\Api\Endpoints;

class Subscription extends Endpoint
{
    public function getSub(
        string $token,
        string $userAgent = '',
        array  $hwidHeaders = []
    ): mixed {
        return $this->client->get(
            $this->client->getSubPath() . $token . '/',
            [],
            array_merge(['User-Agent' => $userAgent], $hwidHeaders)
        );
    }

    public function getInfo(string $token): mixed
    {
        return $this->client->get($this->client->getSubPath() . $token . '/info');
    }

    public function getRaw(string $token): mixed
    {
        return $this->client->get($this->client->getSubPath() . $token . '/raw');
    }

    public function getApps(string $token): mixed
    {
        return $this->client->get($this->client->getSubPath() . $token . '/apps');
    }

    public function getUsage(
        string $token,
        string $period = 'hour',
        ?string $start = null,
        ?string $end = null
    ): mixed {
        return $this->client->get($this->client->getSubPath() . $token . '/usage', [
            'period' => $period,
            'start'  => $start,
            'end'    => $end,
        ]);
    }

    public function getByClient(
        string $token,
        string $clientType = 'links',
        array  $hwidHeaders = []
    ): mixed {
        return $this->client->get(
            $this->client->getSubPath() . $token . '/' . $clientType,
            [],
            $hwidHeaders
        );
    }
}
