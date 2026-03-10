<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use AiClient\Factory\AiFactory;
use AiClient\Request\ChatRequest;

// ==================== 使用方式 ====================
// 直接在配置数组中传入 API Key 和模型等参数

// ==================== 1. 火山引擎示例 ====================
echo "=== 火山引擎 - 普通对话 ===\n";

$volcengine = AiFactory::make('volcengine', [
    'api_key' => 'your-volcengine-api-key',
    'model' => 'deepseek-v3',  // 指定具体模型名称
    // 'version' => 'v3',  // 默认就是 v3，可省略
]);

$request = new ChatRequest();
$request->prompt = '你好，请介绍一下自己';
$request->temperature = 0.7;

$response = $volcengine->chat($request);
echo "回答: " . $response->content . "\n\n";

// 方式2：请求中覆盖模型（优先级更高）
echo "=== 火山引擎 - 请求中覆盖模型 ===\n";
$request2 = new ChatRequest();
$request2->prompt = '你好';
$request2->model = 'qwen-max';  // 覆盖配置中的模型

$response2 = $volcengine->chat($request2);
echo "回答: " . $response2->content . "\n\n";

// 流式对话
echo "=== 火山引擎 - 流式对话 ===\n";
$volcengine->chatStream($request, function (array $data) {
    $content = $data['choices'][0]['delta']['content'] ?? '';
    echo $content;
});
echo "\n\n";

// ==================== 2. 百度千帆示例 ====================
echo "=== 百度千帆 - 配置中指定模型 ===\n";

$qianfan = AiFactory::make('qianfan', [
    'api_key' => 'your-qianfan-api-key',
    'api_secret' => 'your-qianfan-secret',
    'model' => 'qwen-max',  // 指定具体模型名称
    'version' => 'v2',  // 默认 v2，可指定 v1
]);

$request3 = new ChatRequest();
$request3->messages = [
    ['role' => 'user', 'content' => '写一首关于春天的诗'],
];

$response3 = $qianfan->chat($request3);
echo "回答: " . $response3->content . "\n\n";

// ==================== 3. OpenAI 示例 ====================
echo "=== OpenAI - 配置中指定模型 ===\n";

$openai = AiFactory::make('openai', [
    'api_key' => 'your-openai-api-key',
    'model' => 'gpt-4',  // 指定具体模型名称
    // 'base_url' => 'https://api.deepseek.com/v1/',  // 可自定义 base_url
]);

$request4 = new ChatRequest();
$request4->prompt = 'What is PHP?';
$request4->maxTokens = 100;

$response4 = $openai->chat($request4);
echo "回答: " . $response4->content . "\n\n";

// ==================== 4. 腾讯混元示例 ====================
echo "=== 腾讯混元 - 配置中指定模型 ===\n";

$hunyuan = AiFactory::make('hunyuan', [
    'api_key' => 'your-hunyuan-api-key',
    'model' => 'hunyuan-pro',  // 指定具体模型名称
]);

$request5 = new ChatRequest();
$request5->prompt = '讲一个笑话';

$hunyuan->chatStream($request5, function (array $data) {
    echo $data['Choices'][0]['Delta']['Content'] ?? '';
});
echo "\n";
