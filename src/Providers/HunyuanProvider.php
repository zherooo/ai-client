<?php

declare(strict_types=1);

namespace AiClient\Providers;

use AiClient\Config\AiConfig;
use AiClient\Contracts\AiClientInterface;
use AiClient\Models\ModelRegistry;
use AiClient\Request\ChatRequest;
use AiClient\Response\ChatResponse;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class HunyuanProvider implements AiClientInterface
{
    protected AiConfig $config;

    protected Client $httpClient;

    /**
     * 版本基础 URL 映射
     */
    protected static array $versionUrls = [
        'v1' => 'https://hunyuan.tencentcloudapi.com/',
    ];

    public function __construct(AiConfig $config)
    {
        $this->config = $config;
        $this->httpClient = new Client([
            'base_uri' => $this->resolveBaseUrl(),
            'timeout' => 30,
        ]);
    }

    /**
     * 解析基础 URL
     */
    protected function resolveBaseUrl(): string
    {
        if ($this->config->baseUrl !== null) {
            return $this->config->baseUrl;
        }

        $version = strtolower($this->config->version);

        return self::$versionUrls[$version] ?? self::$versionUrls['v1'];
    }

    public function chat(ChatRequest $request): ChatResponse
    {
        $response = new ChatResponse();

        try {
            $result = $this->httpClient->post('', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->config->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => $this->buildRequestBody($request),
            ]);

            $data = json_decode($result->getBody()->getContents(), true);
            $response->raw = $data;
            $response->content = $data['Response']['Choices'][0]['Message']['Content'] ?? '';
        } catch (GuzzleException $e) {
            $response->content = '';
            $response->raw = ['error' => $e->getMessage()];
        }

        return $response;
    }

    public function chatStream(ChatRequest $request, callable $callback): void
    {
        $request->stream = true;

        try {
            $result = $this->httpClient->post('', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->config->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => $this->buildRequestBody($request),
                'stream' => true,
            ]);

            $body = $result->getBody();
            $buffer = '';

            while (!$body->eof()) {
                $buffer .= $body->read(1024);
                $lines = explode("\n", $buffer);
                $buffer = array_pop($lines);

                foreach ($lines as $line) {
                    $this->processStreamLine($line, $callback);
                }
            }

            if ($buffer !== '') {
                $this->processStreamLine($buffer, $callback);
            }
        } catch (GuzzleException $e) {
            $callback(['error' => $e->getMessage()]);
        }
    }

    protected function buildRequestBody(ChatRequest $request): array
    {
        // 优先使用请求中的模型，其次使用配置中的模�?
        $model = $request->model ?: $this->config->model ?: '';

        $body = [
            'Model' => ModelRegistry::resolve('hunyuan', $model),
            'Stream' => $request->stream,
        ];

        if (!empty($request->messages)) {
            $body['Messages'] = $request->messages;
        } elseif ($request->prompt !== null) {
            $body['Messages'] = [['Role' => 'user', 'Content' => $request->prompt]];
        }

        if ($request->temperature !== null) {
            $body['Temperature'] = $request->temperature;
        }

        if ($request->maxTokens !== null) {
            $body['MaxTokens'] = $request->maxTokens;
        }

        if ($request->topP !== null) {
            $body['TopP'] = $request->topP;
        }

        if (!empty($request->extra)) {
            $body = array_merge($body, $request->extra);
        }

        return $body;
    }

    protected function processStreamLine(string $line, callable $callback): void
    {
        $line = trim($line);

        if ($line === '') {
            return;
        }

        $json = json_decode($line, true);

        if ($json !== null) {
            $callback($json);
        }
    }
}
