<?php

namespace Pasarguard\Api\Endpoints;

class Core extends Endpoint
{
    public function all(array $query = []): mixed
    {
        return $this->client->get('/api/cores', $query);
    }

    public function simple(array $query = []): mixed
    {
        return $this->client->get('/api/cores/simple', $query);
    }

    public function create(array $data): mixed
    {
        return $this->client->post('/api/core', $data);
    }

    public function get(int|string $id): mixed
    {
        return $this->client->get("/api/core/{$id}");
    }

    public function update(int|string $id, array $data, bool $restartNodes): mixed
    {
        return $this->client->put(
            "/api/core/{$id}",
            $data,
            ['restart_nodes' => $restartNodes]
        );
    }

    public function delete(int|string $id, ?bool $restartNodes = null): mixed
    {
        return $this->client->delete("/api/core/{$id}", [], [
            'restart_nodes' => $restartNodes,
        ]);
    }

    public function restart(int|string $id): mixed
    {
        return $this->client->post("/api/core/{$id}/restart");
    }

    public function bulkDelete(array $ids): mixed
    {
        return $this->client->post('/api/cores/bulk/delete', ['ids' => $ids]);
    }
}
