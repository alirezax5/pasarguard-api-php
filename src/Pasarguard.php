<?php

namespace Pasarguard\Api;

use Pasarguard\Api\Endpoints\Admin;
use Pasarguard\Api\Endpoints\AdminRoles;
use Pasarguard\Api\Endpoints\ClientTemplate;
use Pasarguard\Api\Endpoints\Core;
use Pasarguard\Api\Endpoints\Groups;
use Pasarguard\Api\Endpoints\Host;
use Pasarguard\Api\Endpoints\Node;
use Pasarguard\Api\Endpoints\Settings;
use Pasarguard\Api\Endpoints\Setup;
use Pasarguard\Api\Endpoints\Subscription;
use Pasarguard\Api\Endpoints\System;
use Pasarguard\Api\Endpoints\User;
use Pasarguard\Api\Endpoints\UserHWID;
use Pasarguard\Api\Endpoints\UserTemplate;
use Pasarguard\Api\Http\HttpClient;
use GuzzleHttp\Client;

class Pasarguard
{
    private HttpClient $client;

    public Admin $admin;
    public AdminRoles $adminRoles;
    public ClientTemplate $clientTemplate;
    public Core $core;
    public Groups $groups;
    public Host $host;
    public Node $node;
    public Settings $settings;
    public Setup $setup;
    public Subscription $subscription;
    public System $system;
    public User $user;
    public UserHWID $userHWID;
    public UserTemplate $userTemplate;

    public function __construct(string $url, string $subPath = '/getConfig/')
    {
        $this->client = new HttpClient(
            new Client(['base_uri' => $url]),
            $subPath
        );

        $this->admin           = new Admin($this->client);
        $this->adminRoles      = new AdminRoles($this->client);
        $this->clientTemplate  = new ClientTemplate($this->client);
        $this->core            = new Core($this->client);
        $this->groups          = new Groups($this->client);
        $this->host            = new Host($this->client);
        $this->node            = new Node($this->client);
        $this->settings        = new Settings($this->client);
        $this->setup           = new Setup($this->client);
        $this->subscription    = new Subscription($this->client);
        $this->system          = new System($this->client);
        $this->user            = new User($this->client);
        $this->userHWID        = new UserHWID($this->client);
        $this->userTemplate    = new UserTemplate($this->client);
    }

    public function setToken(string $token): self
    {
        $this->client->setToken($token);
        return $this;
    }

    public function getToken(): ?string
    {
        return $this->client->getToken();
    }

    public function getHttpClient(): HttpClient
    {
        return $this->client;
    }
}
