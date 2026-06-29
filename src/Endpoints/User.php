<?php

namespace Pasarguard\Api\Endpoints;

class User extends Endpoint
{
    public function all(array $query = []): mixed
    {
        return $this->client->get('/api/users', $query);
    }

    public function simple(array $query = []): mixed
    {
        return $this->client->get('/api/users/simple', $query);
    }

    public function create(array $data): mixed
    {
        return $this->client->post('/api/user', $data);
    }

    public function get(string $username): mixed
    {
        return $this->client->get("/api/user/{$username}");
    }

    public function getByUsername(string $username): mixed
    {
        return $this->client->get("/api/user/by-username/{$username}");
    }

    public function getById(int|string $id): mixed
    {
        return $this->client->get("/api/user/by-id/{$id}");
    }

    public function update(string $username, array $data): mixed
    {
        return $this->client->put("/api/user/{$username}", $data);
    }

    public function updateByUsername(string $username, array $data): mixed
    {
        return $this->client->put("/api/user/by-username/{$username}", $data);
    }

    public function updateById(int|string $id, array $data): mixed
    {
        return $this->client->put("/api/user/by-id/{$id}", $data);
    }

    public function delete(string $username): mixed
    {
        return $this->client->delete("/api/user/{$username}");
    }

    public function deleteByUsername(string $username): mixed
    {
        return $this->client->delete("/api/user/by-username/{$username}");
    }

    public function deleteById(int|string $id): mixed
    {
        return $this->client->delete("/api/user/by-id/{$id}");
    }

    public function setDisabled(string $username, bool $disabled): mixed
    {
        return $this->client->put(
            "/api/user/{$username}/disabled",
            ['disabled' => $disabled]
        );
    }

    public function setDisabledByUsername(string $username, bool $disabled): mixed
    {
        return $this->client->put(
            "/api/user/by-username/{$username}/disabled",
            ['disabled' => $disabled]
        );
    }

    public function setDisabledById(int|string $id, bool $disabled): mixed
    {
        return $this->client->put(
            "/api/user/by-id/{$id}/disabled",
            ['disabled' => $disabled]
        );
    }

    public function reset(string $username): mixed
    {
        return $this->client->post("/api/user/{$username}/reset");
    }

    public function resetByUsername(string $username): mixed
    {
        return $this->client->post("/api/user/by-username/{$username}/reset");
    }

    public function resetById(int|string $id): mixed
    {
        return $this->client->post("/api/user/by-id/{$id}/reset");
    }

    public function resetAll(): mixed
    {
        return $this->client->post('/api/users/reset');
    }

    public function revokeSubscription(string $username): mixed
    {
        return $this->client->post("/api/user/{$username}/revoke_sub");
    }

    public function revokeSubscriptionByUsername(string $username): mixed
    {
        return $this->client->post("/api/user/by-username/{$username}/revoke_sub");
    }

    public function revokeSubscriptionById(int|string $id): mixed
    {
        return $this->client->post("/api/user/by-id/{$id}/revoke_sub");
    }

    public function setOwner(string $username, string $adminUsername): mixed
    {
        return $this->client->put(
            "/api/user/{$username}/set_owner",
            [],
            ['admin_username' => $adminUsername]
        );
    }

    public function setOwnerByUsername(string $username, string $adminUsername): mixed
    {
        return $this->client->put(
            "/api/user/by-username/{$username}/set_owner",
            [],
            ['admin_username' => $adminUsername]
        );
    }

    public function setOwnerById(int|string $id, string $adminUsername): mixed
    {
        return $this->client->put(
            "/api/user/by-id/{$id}/set_owner",
            [],
            ['admin_username' => $adminUsername]
        );
    }

    public function activeNext(string $username): mixed
    {
        return $this->client->post("/api/user/{$username}/active_next");
    }

    public function activeNextByUsername(string $username): mixed
    {
        return $this->client->post("/api/user/by-username/{$username}/active_next");
    }

    public function activeNextById(int|string $id): mixed
    {
        return $this->client->post("/api/user/by-id/{$id}/active_next");
    }

    public function getSubscriptionById(int|string $id, string $clientType = 'links'): mixed
    {
        return $this->client->get("/api/user/{$id}/subscription/{$clientType}");
    }

    public function subUpdateList(string $username, int $offset = 0, int $limit = 10): mixed
    {
        return $this->client->get(
            "/api/user/{$username}/sub_update",
            ['offset' => $offset, 'limit' => $limit]
        );
    }

    public function subUpdateListByUsername(string $username, int $offset = 0, int $limit = 10): mixed
    {
        return $this->client->get(
            "/api/user/by-username/{$username}/sub_update",
            ['offset' => $offset, 'limit' => $limit]
        );
    }

    public function subUpdateListById(int|string $id, int $offset = 0, int $limit = 10): mixed
    {
        return $this->client->get(
            "/api/user/by-id/{$id}/sub_update",
            ['offset' => $offset, 'limit' => $limit]
        );
    }

    public function subUpdateChart(?int $userId = null, ?string $username = null, ?int $adminId = null): mixed
    {
        return $this->client->get('/api/users/sub_update/chart', [
            'user_id'  => $userId,
            'username' => $username,
            'admin_id' => $adminId,
        ]);
    }

    public function usage(
        string $username,
        string $period = 'hour',
        ?int   $nodeId = null,
        ?bool  $groupByNode = null,
        ?string $start = null,
        ?string $end = null
    ): mixed {
        return $this->client->get("/api/user/{$username}/usage", [
            'period'        => $period,
            'node_id'       => $nodeId,
            'group_by_node' => $groupByNode,
            'start'         => $start,
            'end'           => $end,
        ]);
    }

    public function usageByUsername(
        string $username,
        string $period = 'hour',
        ?int   $nodeId = null,
        ?bool  $groupByNode = null,
        ?string $start = null,
        ?string $end = null
    ): mixed {
        return $this->client->get("/api/user/by-username/{$username}/usage", [
            'period'        => $period,
            'node_id'       => $nodeId,
            'group_by_node' => $groupByNode,
            'start'         => $start,
            'end'           => $end,
        ]);
    }

    public function usageById(
        int|string $id,
        string $period = 'hour',
        ?int   $nodeId = null,
        ?bool  $groupByNode = null,
        ?string $start = null,
        ?string $end = null
    ): mixed {
        return $this->client->get("/api/user/by-id/{$id}/usage", [
            'period'        => $period,
            'node_id'       => $nodeId,
            'group_by_node' => $groupByNode,
            'start'         => $start,
            'end'           => $end,
        ]);
    }

    public function usageUsers(
        string $period = 'hour',
        ?int   $nodeId = null,
        ?bool  $groupByNode = null,
        ?string $start = null,
        ?string $end = null,
        ?array $admin = null
    ): mixed {
        return $this->client->get('/api/users/usage', [
            'period'        => $period,
            'node_id'       => $nodeId,
            'group_by_node' => $groupByNode,
            'start'         => $start,
            'end'           => $end,
            'admin'         => $admin,
        ]);
    }

    public function counts(
        string $metric,
        string $period = 'hour',
        ?int   $nodeId = null,
        ?bool  $groupByNode = null,
        ?string $start = null,
        ?string $end = null,
        ?array $admin = null
    ): mixed {
        return $this->client->get("/api/users/counts/{$metric}", [
            'period'        => $period,
            'node_id'       => $nodeId,
            'group_by_node' => $groupByNode,
            'start'         => $start,
            'end'           => $end,
            'admin'         => $admin,
        ]);
    }

    public function getExpired(
        string  $target = 'expired',
        ?string $expiredAfter = null,
        ?string $expiredBefore = null,
        ?string $adminUsername = null
    ): mixed {
        return $this->client->get('/api/users/expired', [
            'target'          => $target,
            'expired_after'   => $expiredAfter,
            'expired_before'  => $expiredBefore,
            'admin_username'  => $adminUsername,
        ]);
    }

    public function deleteExpired(
        string  $target = 'expired',
        ?string $expiredAfter = null,
        ?string $expiredBefore = null,
        ?string $adminUsername = null
    ): mixed {
        return $this->client->delete('/api/users/expired', [], [
            'target'          => $target,
            'expired_after'   => $expiredAfter,
            'expired_before'  => $expiredBefore,
            'admin_username'  => $adminUsername,
        ]);
    }

    public function bulkDelete(array $ids): mixed
    {
        return $this->client->post('/api/users/bulk/delete', ['ids' => $ids]);
    }

    public function bulkReset(array $ids): mixed
    {
        return $this->client->post('/api/users/bulk/reset', ['ids' => $ids]);
    }

    public function bulkDisable(array $ids): mixed
    {
        return $this->client->post('/api/users/bulk/disable', ['ids' => $ids]);
    }

    public function bulkEnable(array $ids): mixed
    {
        return $this->client->post('/api/users/bulk/enable', ['ids' => $ids]);
    }

    public function bulkRevokeSub(array $ids): mixed
    {
        return $this->client->post('/api/users/bulk/revoke_sub', ['ids' => $ids]);
    }

    public function bulkSetOwner(array $ids, string $adminUsername): mixed
    {
        return $this->client->put('/api/users/bulk/set_owner', [
            'ids'             => $ids,
            'admin_username' => $adminUsername,
        ]);
    }

    public function createFromTemplate(
        int         $userTemplateId,
        string      $username,
        ?string     $note = null
    ): mixed {
        return $this->client->post('/api/user/from_template', [
            'user_template_id' => $userTemplateId,
            'username'         => $username,
            'note'             => $note,
        ]);
    }

    public function bulkCreateFromTemplate(
        int         $userTemplateId,
        int         $count,
        ?string     $username = null,
        ?string     $strategy = null,
        ?int        $startNumber = null,
        ?string     $note = null
    ): mixed {
        return $this->client->post('/api/users/bulk/from_template', [
            'user_template_id' => $userTemplateId,
            'count'            => $count,
            'username'         => $username,
            'strategy'         => $strategy,
            'start_number'     => $startNumber,
            'note'             => $note,
        ]);
    }

    public function bulkApplyTemplate(
        int         $userTemplateId,
        ?array      $ids = null,
        ?string     $note = null
    ): mixed {
        return $this->client->post('/api/users/bulk/apply_template', [
            'user_template_id' => $userTemplateId,
            'ids'              => $ids,
            'note'             => $note,
        ]);
    }

    public function modifyFromTemplate(string $username, int $userTemplateId, ?string $note = null): mixed
    {
        return $this->client->put("/api/user/from_template/{$username}", [
            'user_template_id' => $userTemplateId,
            'note'             => $note,
        ]);
    }

    public function modifyFromTemplateByUsername(string $username, int $userTemplateId, ?string $note = null): mixed
    {
        return $this->client->put("/api/user/from_template/by-username/{$username}", [
            'user_template_id' => $userTemplateId,
            'note'             => $note,
        ]);
    }

    public function modifyFromTemplateById(int|string $id, int $userTemplateId, ?string $note = null): mixed
    {
        return $this->client->put("/api/user/from_template/by-id/{$id}", [
            'user_template_id' => $userTemplateId,
            'note'             => $note,
        ]);
    }

    public function bulkExpire(array $data): mixed
    {
        return $this->client->post('/api/users/bulk/expire', $data);
    }

    public function bulkDataLimit(array $data): mixed
    {
        return $this->client->post('/api/users/bulk/data_limit', $data);
    }

    public function bulkProxySettings(array $data): mixed
    {
        return $this->client->post('/api/users/bulk/proxy_settings', $data);
    }

    public function bulkWireguardReallocatePeerIps(array $data): mixed
    {
        return $this->client->post('/api/users/bulk/wireguard/reallocate-peer-ips', $data);
    }
}
