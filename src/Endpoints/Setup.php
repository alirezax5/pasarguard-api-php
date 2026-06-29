<?php

namespace Pasarguard\Api\Endpoints;

class Setup extends Endpoint
{
    public function createOwner(string $key, string $password, string $username): mixed
    {
        return $this->client->post('/api/setup/owner', [
            'key'       => $key,
            'password'  => $password,
            'username'  => $username,
        ]);
    }

    public function resetOwnerPassword(string $key, string $password): mixed
    {
        return $this->client->patch('/api/setup/owner', [
            'key'      => $key,
            'password' => $password,
        ]);
    }

    public function deleteOwner(string $key): mixed
    {
        return $this->client->delete('/api/setup/owner', [], ['key' => $key]);
    }

    public function upgradeOwner(string $key, string $username): mixed
    {
        return $this->client->post('/api/setup/owner/upgrade', [
            'key'      => $key,
            'username' => $username,
        ]);
    }
}
