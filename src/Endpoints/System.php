<?php

namespace Pasarguard\Api\Endpoints;

class System extends Endpoint
{
    public function stats(?string $adminUsername = null): mixed
    {
        return $this->client->get('/api/system', [
            'admin_username' => $adminUsername,
        ]);
    }

    public function resourcesStats(): mixed
    {
        return $this->client->get('/api/system/resources');
    }

    public function usersStats(?string $adminUsername = null): mixed
    {
        return $this->client->get('/api/system/users', [
            'admin_username' => $adminUsername,
        ]);
    }

    public function inbounds(): mixed
    {
        return $this->client->get('/api/inbounds');
    }

    public function inboundsDetails(): mixed
    {
        return $this->client->get('/api/inbounds/details');
    }

    public function workersHealth(): mixed
    {
        return $this->client->get('/api/workers/health');
    }
}
