<?php

namespace Pasarguard\Api\Endpoints;

class Host extends Endpoint
{
    public function all(array $query = []): mixed
    {
        return $this->client->get('/api/hosts', $query);
    }

    public function create(array $data): mixed
    {
        return $this->client->post('/api/host/', $data);
    }

    public function get(int|string $id): mixed
    {
        return $this->client->get("/api/host/{$id}");
    }

    public function update(int|string $id, array $data): mixed
    {
        return $this->client->put("/api/host/{$id}", $data);
    }

    public function bulkUpdate(array $hosts): mixed
    {
        return $this->client->put('/api/hosts', $hosts);
    }

    public function delete(int|string $id): mixed
    {
        return $this->client->delete("/api/host/{$id}");
    }

    public function bulkDelete(array $ids): mixed
    {
        return $this->client->post('/api/hosts/bulk/delete', ['ids' => $ids]);
    }

    public function bulkDisable(array $ids): mixed
    {
        return $this->client->post('/api/hosts/bulk/disable', ['ids' => $ids]);
    }

    public function bulkEnable(array $ids): mixed
    {
        return $this->client->post('/api/hosts/bulk/enable', ['ids' => $ids]);
    }
}
