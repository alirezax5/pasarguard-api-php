<?php

namespace Pasarguard\Api\Endpoints;

class Admin extends Endpoint
{
    public function adminToken(string $username, string $password): mixed
    {
        return $this->client->postForm(
            '/api/admin/token',
            ['username' => $username, 'password' => $password]
        );
    }

    public function miniAppToken(string $telegramAuthorization): mixed
    {
        return $this->client->post(
            '/api/admin/miniapp/token',
            [],
            [],
            ['x-telegram-authorization' => $telegramAuthorization]
        );
    }

    public function me(): mixed
    {
        return $this->client->get('/api/admin');
    }

    public function all(array $query = []): mixed
    {
        return $this->client->get('/api/admins', $query);
    }

    public function simple(array $query = []): mixed
    {
        return $this->client->get('/api/admins/simple', $query);
    }

    public function create(array $data): mixed
    {
        return $this->client->post('/api/admin', $data);
    }

    public function update(string $username, array $data): mixed
    {
        return $this->client->put("/api/admin/{$username}", $data);
    }

    public function updateByUsername(string $username, array $data): mixed
    {
        return $this->client->put("/api/admin/by-username/{$username}", $data);
    }

    public function updateById(int|string $id, array $data): mixed
    {
        return $this->client->put("/api/admin/by-id/{$id}", $data);
    }

    public function delete(string $username): mixed
    {
        return $this->client->delete("/api/admin/{$username}");
    }

    public function deleteByUsername(string $username): mixed
    {
        return $this->client->delete("/api/admin/by-username/{$username}");
    }

    public function deleteById(int|string $id): mixed
    {
        return $this->client->delete("/api/admin/by-id/{$id}");
    }

    public function usage(
        string $username,
        string $period = 'hour',
        ?int   $nodeId = null,
        ?bool  $groupByNode = null,
        ?string $start = null,
        ?string $end = null
    ): mixed {
        return $this->client->get(
            "/api/admin/{$username}/usage",
            [
                'period'        => $period,
                'node_id'       => $nodeId,
                'group_by_node' => $groupByNode,
                'start'         => $start,
                'end'           => $end,
            ]
        );
    }

    public function usageByUsername(
        string $username,
        string $period = 'hour',
        ?int   $nodeId = null,
        ?bool  $groupByNode = null,
        ?string $start = null,
        ?string $end = null
    ): mixed {
        return $this->client->get(
            "/api/admin/by-username/{$username}/usage",
            [
                'period'        => $period,
                'node_id'       => $nodeId,
                'group_by_node' => $groupByNode,
                'start'         => $start,
                'end'           => $end,
            ]
        );
    }

    public function usageById(
        int|string $id,
        string $period = 'hour',
        ?int   $nodeId = null,
        ?bool  $groupByNode = null,
        ?string $start = null,
        ?string $end = null
    ): mixed {
        return $this->client->get(
            "/api/admin/by-id/{$id}/usage",
            [
                'period'        => $period,
                'node_id'       => $nodeId,
                'group_by_node' => $groupByNode,
                'start'         => $start,
                'end'           => $end,
            ]
        );
    }

    public function disableUsers(string $username): mixed
    {
        return $this->client->post("/api/admin/{$username}/users/disable");
    }

    public function disableUsersByUsername(string $username): mixed
    {
        return $this->client->post("/api/admin/by-username/{$username}/users/disable");
    }

    public function disableUsersById(int|string $id): mixed
    {
        return $this->client->post("/api/admin/by-id/{$id}/users/disable");
    }

    public function activateUsers(string $username): mixed
    {
        return $this->client->post("/api/admin/{$username}/users/activate");
    }

    public function activateUsersByUsername(string $username): mixed
    {
        return $this->client->post("/api/admin/by-username/{$username}/users/activate");
    }

    public function activateUsersById(int|string $id): mixed
    {
        return $this->client->post("/api/admin/by-id/{$id}/users/activate");
    }

    public function reset(string $username): mixed
    {
        return $this->client->post("/api/admin/{$username}/reset");
    }

    public function resetByUsername(string $username): mixed
    {
        return $this->client->post("/api/admin/by-username/{$username}/reset");
    }

    public function resetById(int|string $id): mixed
    {
        return $this->client->post("/api/admin/by-id/{$id}/reset");
    }

    public function removeUsers(string $username): mixed
    {
        return $this->client->delete("/api/admin/{$username}/users");
    }

    public function removeUsersByUsername(string $username): mixed
    {
        return $this->client->delete("/api/admin/by-username/{$username}/users");
    }

    public function removeUsersById(int|string $id): mixed
    {
        return $this->client->delete("/api/admin/by-id/{$id}/users");
    }

    public function bulkDelete(array $ids): mixed
    {
        return $this->client->post('/api/admins/bulk/delete', ['ids' => $ids]);
    }

    public function bulkReset(array $ids): mixed
    {
        return $this->client->post('/api/admins/bulk/reset', ['ids' => $ids]);
    }

    public function bulkDisable(array $ids): mixed
    {
        return $this->client->post('/api/admins/bulk/disable', ['ids' => $ids]);
    }

    public function bulkEnable(array $ids): mixed
    {
        return $this->client->post('/api/admins/bulk/enable', ['ids' => $ids]);
    }

    public function bulkDisableUsers(array $ids): mixed
    {
        return $this->client->post('/api/admins/bulk/users/disable', ['ids' => $ids]);
    }

    public function bulkActivateUsers(array $ids): mixed
    {
        return $this->client->post('/api/admins/bulk/users/activate', ['ids' => $ids]);
    }

    public function bulkRemoveUsers(array $ids): mixed
    {
        return $this->client->delete('/api/admins/bulk/users', ['ids' => $ids]);
    }
}
