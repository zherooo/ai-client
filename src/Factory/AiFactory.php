<?php

declare(strict_types=1);

namespace AiClient\Factory;

use AiClient\Config\AiConfig;
use AiClient\Contracts\AiClientInterface;
use AiClient\Providers\QianfanProvider;
use AiClient\Providers\VolcengineProvider;
use AiClient\Providers\HunyuanProvider;
use AiClient\Providers\OpenAIProvider;

class AiFactory
{
    private static array $providers = [
        'qianfan' => QianfanProvider::class,
        'volcengine' => VolcengineProvider::class,
        'hunyuan' => HunyuanProvider::class,
        'openai' => OpenAIProvider::class,
    ];

    /**
     * 创建 AI 客户端实例
     *
     * @param string $provider 提供商名称 (qianfan, volcengine, hunyuan, openai)
     * @param array $config 配置数组，包含 api_key, api_secret, base_url, version, model 等
     */
    public static function make(string $provider, array $config): AiClientInterface
    {
        $config['provider'] = $provider;
        $aiConfig = new AiConfig($config);

        $providerClass = self::$providers[$provider] ?? throw new \InvalidArgumentException("Unknown provider: {$provider}");

        return new $providerClass($aiConfig);
    }
}
