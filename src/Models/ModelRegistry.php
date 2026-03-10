<?php

declare(strict_types=1);

namespace AiClient\Models;

class ModelRegistry
{
    /**
     * 模型映射配置
     * 支持别名映射到具体模型，或别名映射到多个版本的具体模型数组
     */
    private static array $mappings = [
        'qianfan' => [
            'deepseek' => 'deepseek-chat',
            'qwen' => 'qwen-max',
            'doubao' => 'doubao-pro',
        ],
        'volcengine' => [
            'deepseek' => 'deepseek-v3',
            'qwen' => 'qwen-max',
            'doubao' => 'doubao-pro',
        ],
        'hunyuan' => [
            'hunyuan' => 'hunyuan-pro',
        ],
        'openai' => [
            'deepseek' => 'deepseek-chat',
            'gpt' => 'gpt-4',
        ],
    ];

    /**
     * 解析模型别名到具体模型名称
     */
    public static function resolve(string $provider, string $model): string
    {
        return self::$mappings[$provider][$model] ?? $model;
    }

    /**
     * 获取指定 provider 下的所有模型映射
     */
    public static function getMappings(string $provider): array
    {
        return self::$mappings[$provider] ?? [];
    }

    /**
     * 检查模型别名是否存在
     */
    public static function hasAlias(string $provider, string $alias): bool
    {
        return isset(self::$mappings[$provider][$alias]);
    }

    /**
     * 获取所有支持的模型别名列表
     */
    public static function getAliases(string $provider): array
    {
        return array_keys(self::$mappings[$provider] ?? []);
    }
}
