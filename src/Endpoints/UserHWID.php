<?php

namespace Pasarguard\Api\Endpoints;

class UserHWID extends Endpoint
{
    public function all(int|string $userId): mixed
    {
        return $this->client->get("/api/user/{$userId}/hwids");
    }

    public function delete(int|string $userId, string $hwid): mixed
    {
        return $this->client->delete("/api/user/{$userId}/hwids/{$hwid}");
    }

    public function reset(int|string $userId): mixed
    {
        return $this->client->post("/api/user/{$userId}/hwids/reset");
    }
}
