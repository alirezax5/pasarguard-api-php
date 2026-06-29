<?php

include 'vendor/autoload.php';

use Pasarguard\Api\Pasarguard;

$pg = new Pasarguard(getenv('PASARGUARD_URL'), '/getConfig/');
$an = $pg->admin->adminToken(getenv('PASARGUARD_USER'), getenv('PASARGUARD_PASS'));
$pg->setToken($an->access_token);

try {
    $users = $pg->user->all();
    echo '<pre>';
    var_dump($users);
} catch (\Exception $exception) {
    print_r($exception);
}
