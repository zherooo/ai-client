# ai-client-aggregation

统一 AI 客户端 SDK，支持调用多个中国 AI 平台。

## 支持平台

- 百度千帆
- 火山引擎
- 腾讯混元
- OpenAI 兼容接口

## 设计目标

1 统一 AI 对话接口  
2 支持 prompt 和 messages  
3 支持普通返回和流式返回  
4 支持模型抽象（deepseek / qwen 等）  
5 支持平台 API 版本升级  
6 使用工厂模式创建客户端  
7 Composer 包

---

# 架构设计

整体架构

Factory
→ Provider
→ Version Adapter
→ HTTP Client

说明：

Factory  
创建 Provider

Provider  
负责平台逻辑

Version Adapter  
处理 API 版本升级

---

# 目录结构

src/

Contracts  
AiClientInterface

Factory  
AiFactory

Providers  
QianfanProvider  
VolcengineProvider  
HunyuanProvider  
OpenAIProvider

Versions  
Qianfan/V1  
Qianfan/V2  
Volcengine/V3  
OpenAI/V1  
OpenAI/V2  

Request  
ChatRequest

Response  
ChatResponse

Models  
ModelRegistry

Stream  
SSEParser

Config  
AiConfig

---

# 统一接口

所有 Provider 必须实现：

AiClientInterface

方法：

chat()

普通对话

chatStream()

流式对话

---

# 统一请求参数

ChatRequest

参数：

prompt string  
messages array  
model string  
temperature float  
max_tokens int  
top_p float  
stream bool  
extra array

---

# 统一返回

ChatResponse

字段：

content string  
raw array

---

# 模型使用

用户直接指定具体模型名称：

```php
$request->model = 'deepseek-v3';  // 火山引擎
$request->model = 'qwen-max';     // 百度千帆
$request->model = 'gpt-4';        // OpenAI
$request->model = 'hunyuan-pro';  // 腾讯混元
```

也可以在 Factory 配置中设置默认模型：

```php
$ai = AiFactory::make('volcengine', [
    'api_key' => 'xxx',
    'model' => 'deepseek-v3',  // 默认模型
]);
```

---

# 流式返回

所有 Provider 必须支持：

chatStream()

使用 SSEParser 解析：

data: {json}
data: [DONE]

---

# Provider 规范

Provider 必须实现：

chat(ChatRequest)

chatStream(ChatRequest, callback)

职责：

1 参数转换
2 API调用
3 返回统一格式

---

# API 版本兼容

平台 API 可能升级。

例如：

Qianfan

V1  
V2  

Volcengine

V3（当前主流版本，V1/V2 已下线）

OpenAI

V1  
V2（Assistants API）

Provider 通过 version 配置选择版本。

示例：

$config["version"] = "v2"

---

# Factory

统一创建客户端：

AiFactory::make(provider, config)

支持：

qianfan  
volcengine  
hunyuan  
openai

---

# 使用示例

## 安装

```bash
composer require zherooo/ai-client
```

## 快速开始

```php
use AiClient\Factory\AiFactory;
use AiClient\Request\ChatRequest;

// 创建客户端
$ai = AiFactory::make('volcengine', [
    'api_key' => 'your-api-key',
    'model' => 'deepseek-v3',  // 设置默认模型
]);

// 创建请求
$request = new ChatRequest();
$request->prompt = '写一首诗';

// 发送请求
$response = $ai->chat($request);
echo $response->content;
```

## 流式输出

```php
$ai->chatStream($request, function (array $data) {
    echo $data['choices'][0]['delta']['content'] ?? '';
});
```

## 请求中覆盖模型

```php
$request = new ChatRequest();
$request->prompt = '你好';
$request->model = 'qwen-max';  // 覆盖默认模型

$response = $ai->chat($request);
```

## 多轮对话

```php
$request = new ChatRequest();
$request->messages = [
    ['role' => 'system', 'content' => '你是一个助手'],
    ['role' => 'user', 'content' => '你好'],
];

$response = $ai->chat($request);
```