<?php

namespace Pasarguard\Api\Endpoints;

class Settings extends Endpoint
{
    public function get(): mixed
    {
        return $this->client->get('/api/settings');
    }

    public function update(array $data): mixed
    {
        return $this->client->put('/api/settings', $data);
    }

    public function general(): mixed
    {
        return $this->client->get('/api/settings/general');
    }
}
