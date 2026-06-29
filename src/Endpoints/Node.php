<?php

namespace Pasarguard\Api\Endpoints;

class Node extends Endpoint
{
    public function settings(): mixed
    {
        return $this->client->get('/api/node/settings');
    }

    public function usage(
        string $period = 'hour',
        ?int   $nodeId = null,
        ?bool  $groupByNode = null,
        ?string $start = null,
        ?string $end = null
    ): mixed {
        return $this->client->get('/api/node/usage', [
            'period'        => $period,
            'node_id'        => $nodeId,
            'group_by_node'  => $groupByNode,
            'start'          => $start,
            'end'            => $end,
        ]);
    }

    public function userCounts(
        string $metric,
        string $period = 'hour',
        ?int   $nodeId = null,
        ?bool  $groupByNode = null,
        ?string $start = null,
        ?string $end = null
    ): mixed {
        return $this->client->get("/api/node/user_counts/{$metric}", [
            'period'        => $period,
            'node_id'        => $nodeId,
            'group_by_node'  => $groupByNode,
            'start'          => $start,
            'end'            => $end,
        ]);
    }

    public function all(array $query = []): mixed
    {
        return $this->client->get('/api/nodes', $query);
    }

    public function simple(array $query = []): mixed
    {
        return $this->client->get('/api/nodes/simple', $query);
    }

    public function create(array $data): mixed
    {
        return $this->client->post('/api/node', $data);
    }

    public function get(int|string $nodeId): mixed
    {
        return $this->client->get("/api/node/{$nodeId}");
    }

    public function update(int|string $nodeId, array $data): mixed
    {
        return $this->client->put("/api/node/{$nodeId}", $data);
    }

    public function sync(int|string $nodeId, bool $flushUsers = false): mixed
    {
        return $this->client->put(
            "/api/node/{$nodeId}/sync",
            [],
            ['flush_users' => $flushUsers]
        );
    }

    public function delete(int|string $nodeId): mixed
    {
        return $this->client->delete("/api/node/{$nodeId}");
    }

    public function updateNode(int|string $nodeId): mixed
    {
        return $this->client->post("/api/node/{$nodeId}/update");
    }

    public function updateCore(int|string $nodeId, string $coreVersion = 'latest'): mixed
    {
        return $this->client->post("/api/node/{$nodeId}/core_update", [
            'core_version' => $coreVersion,
        ]);
    }

    public function updateGeoFiles(int|string $nodeId, string $region): mixed
    {
        return $this->client->post("/api/node/{$nodeId}/geofiles", [
            'region' => $region,
        ]);
    }

    public function resetUsage(int|string $nodeId): mixed
    {
        return $this->client->post("/api/node/{$nodeId}/reset");
    }

    public function reconnect(int|string $nodeId): mixed
    {
        return $this->client->post("/api/node/{$nodeId}/reconnect");
    }

    public function logs(int|string $nodeId): mixed
    {
        return $this->client->get("/api/node/{$nodeId}/logs");
    }

    public function stats(
        int|string $nodeId,
        string $period = 'hour',
        ?string $start = null,
        ?string $end = null
    ): mixed {
        return $this->client->get("/api/node/{$nodeId}/stats", [
            'period' => $period,
            'start'  => $start,
            'end'    => $end,
        ]);
    }

    public function realtimeStats(int|string $nodeId): mixed
    {
        return $this->client->get("/api/node/{$nodeId}/realtime_stats");
    }

    public function outboundsLatency(int|string $nodeId, string $name = '', ?int $timeout = null): mixed
    {
        return $this->client->get("/api/node/{$nodeId}/outbounds_latency", [
            'name'    => $name,
            'timeout' => $timeout,
        ]);
    }

    public function reconnectAll(?int $coreId = null): mixed
    {
        return $this->client->post('/api/nodes/reconnect', [], ['core_id' => $coreId]);
    }

    public function realtimeStatsAll(): mixed
    {
        return $this->client->get('/api/nodes/realtime_stats');
    }

    public function userOnlineIpAllNodes(int|string $userId): mixed
    {
        return $this->client->get("/api/node/online_stats/{$userId}/ip");
    }

    public function userOnlineStats(int|string $nodeId, int|string $userId): mixed
    {
        return $this->client->get("/api/node/{$nodeId}/online_stats/{$userId}");
    }

    public function userOnlineIp(int|string $nodeId, int|string $userId): mixed
    {
        return $this->client->get("/api/node/{$nodeId}/online_stats/{$userId}/ip");
    }

    public function clearUsageData(
        string  $table = 'node_user_usages',
        ?string $start = null,
        ?string $end = null
    ): mixed {
        return $this->client->delete("/api/nodes/clear_usage_data/{$table}", [], [
            'start' => $start,
            'end'   => $end,
        ]);
    }

    public function bulkDelete(array $ids): mixed
    {
        return $this->client->post('/api/nodes/bulk/delete', ['ids' => $ids]);
    }

    public function bulkDisable(array $ids): mixed
    {
        return $this->client->post('/api/nodes/bulk/disable', ['ids' => $ids]);
    }

    public function bulkEnable(array $ids): mixed
    {
        return $this->client->post('/api/nodes/bulk/enable', ['ids' => $ids]);
    }

    public function bulkReset(array $ids): mixed
    {
        return $this->client->post('/api/nodes/bulk/reset', ['ids' => $ids]);
    }

    public function bulkReconnect(array $ids): mixed
    {
        return $this->client->post('/api/nodes/bulk/reconnect', ['ids' => $ids]);
    }

    public function bulkUpdate(array $ids): mixed
    {
        return $this->client->post('/api/nodes/bulk/update', ['ids' => $ids]);
    }
}
