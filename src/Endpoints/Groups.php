<?php

namespace Pasarguard\Api\Endpoints;

class Groups extends Endpoint
{
    public function all(array $query = []): mixed
    {
        return $this->client->get('/api/groups', $query);
    }

    public function simple(array $query = []): mixed
    {
        return $this->client->get('/api/groups/simple', $query);
    }

    public function create(array $data): mixed
    {
        return $this->client->post('/api/group', $data);
    }

    public function get(int|string $id): mixed
    {
        return $this->client->get("/api/group/{$id}");
    }

    public function update(int|string $id, array $data): mixed
    {
        return $this->client->put("/api/group/{$id}", $data);
    }

    public function delete(int|string $id): mixed
    {
        return $this->client->delete("/api/group/{$id}");
    }

    public function bulkAdd(array $data): mixed
    {
        return $this->client->post('/api/groups/bulk/add', $data);
    }

    public function bulkRemove(array $data): mixed
    {
        return $this->client->post('/api/groups/bulk/remove', $data);
    }

    public function bulkDelete(array $ids): mixed
    {
        return $this->client->post('/api/groups/bulk/delete', ['ids' => $ids]);
    }

    public function bulkDisable(array $ids): mixed
    {
        return $this->client->post('/api/groups/bulk/disable', ['ids' => $ids]);
    }

    public function bulkEnable(array $ids): mixed
    {
        return $this->client->post('/api/groups/bulk/enable', ['ids' => $ids]);
    }
}
