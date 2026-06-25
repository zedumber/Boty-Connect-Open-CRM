<?php

namespace App\Contracts\BotyConnect;

interface BotyConnectClient
{
    public function get(string $path, array $query = []): array;

    public function post(string $path, array $payload = []): array;

    public function delete(string $path): array;
}
