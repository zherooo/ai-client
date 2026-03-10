<?php

declare(strict_types=1);

namespace AiClient\Request;

class ChatRequest
{
    public ?string $prompt = null;

    /** @var array<int, array{role: string, content: string}> */
    public array $messages = [];

    public string $model = '';

    public ?float $temperature = null;

    public ?int $maxTokens = null;

    public ?float $topP = null;

    public bool $stream = false;

    public array $extra = [];
}
