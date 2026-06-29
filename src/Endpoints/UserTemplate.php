<?php

namespace Pasarguard\Api\Endpoints;

class UserTemplate extends Endpoint
{
    public function all(array $query = []): mixed
    {
        return $this->client->get('/api/user_templates', $query);
    }

    public function simple(array $query = []): mixed
    {
        return $this->client->get('/api/user_templates/simple', $query);
    }

    public function create(array $data): mixed
    {
        return $this->client->post('/api/user_template', $data);
    }

    public function get(int|string $id): mixed
    {
        return $this->client->get("/api/user_template/{$id}");
    }

    public function update(int|string $id, array $data): mixed
    {
        return $this->client->put("/api/user_template/{$id}", $data);
    }

    public function delete(int|string $id): mixed
    {
        return $this->client->delete("/api/user_template/{$id}");
    }

    public function bulkDelete(array $ids): mixed
    {
        return $this->client->post('/api/user_templates/bulk/delete', ['ids' => $ids]);
    }

    public function bulkDisable(array $ids): mixed
    {
        return $this->client->post('/api/user_templates/bulk/disable', ['ids' => $ids]);
    }

    public function bulkEnable(array $ids): mixed
    {
        return $this->client->post('/api/user_templates/bulk/enable', ['ids' => $ids]);
    }
}
