<?php

declare(strict_types=1);

namespace AiClient\Contracts;

use AiClient\Request\ChatRequest;
use AiClient\Response\ChatResponse;

interface AiClientInterface
{
    public function chat(ChatRequest $request): ChatResponse;

    public function chatStream(ChatRequest $request, callable $callback): void;
}
