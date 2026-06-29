<?php

namespace Pasarguard\Api\Endpoints;

class ClientTemplate extends Endpoint
{
    public function all(array $query = []): mixed
    {
        return $this->client->get('/api/client_templates', $query);
    }

    public function simple(array $query = []): mixed
    {
        return $this->client->get('/api/client_templates/simple', $query);
    }

    public function create(array $data): mixed
    {
        return $this->client->post('/api/client_template', $data);
    }

    public function get(int|string $id): mixed
    {
        return $this->client->get("/api/client_template/{$id}");
    }

    public function update(int|string $id, array $data): mixed
    {
        return $this->client->put("/api/client_template/{$id}", $data);
    }

    public function delete(int|string $id): mixed
    {
        return $this->client->delete("/api/client_template/{$id}");
    }

    public function bulkDelete(array $ids): mixed
    {
        return $this->client->post('/api/client_templates/bulk/delete', ['ids' => $ids]);
    }
}
