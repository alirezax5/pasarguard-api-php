<?php

namespace Pasarguard\Api\Endpoints;

class AdminRoles extends Endpoint
{
    public function all(array $query = []): mixed
    {
        return $this->client->get('/api/admin-roles', $query);
    }

    public function simple(): mixed
    {
        return $this->client->get('/api/admin-roles/simple');
    }

    public function get(int|string $roleId): mixed
    {
        return $this->client->get("/api/admin-role/{$roleId}");
    }

    public function create(array $data): mixed
    {
        return $this->client->post('/api/admin-role', $data);
    }

    public function update(int|string $roleId, array $data): mixed
    {
        return $this->client->put("/api/admin-role/{$roleId}", $data);
    }

    public function delete(int|string $roleId): mixed
    {
        return $this->client->delete("/api/admin-role/{$roleId}");
    }
}
