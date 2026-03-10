<?php

declare(strict_types=1);

namespace AiClient\Config;

class AiConfig
{
    public string $provider;

    public string $apiKey;

    public ?string $apiSecret = null;

    public ?string $baseUrl = null;

    public string $version = 'v1';

    public ?string $model = null;

    public array $extra = [];

    public function __construct(array $config)
    {
        $this->provider = $config['provider'] ?? '';
        $this->apiKey = $config['api_key'] ?? '';
        $this->apiSecret = $config['api_secret'] ?? null;
        $this->baseUrl = $config['base_url'] ?? null;
        $this->version = $config['version'] ?? 'v1';
        $this->model = $config['model'] ?? null;
        $this->extra = $config['extra'] ?? [];
    }
}
