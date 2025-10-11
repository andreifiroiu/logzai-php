<?php

declare(strict_types=1);

namespace LogzAI;

use InvalidArgumentException;

/**
 * LogzAI PHP Client
 */
class Client
{
    private string $apiKey;

    private string $baseUrl;

    /**
     * @var array<string, mixed>
     */
    private array $options;

    /**
     * Initialize the LogzAI client
     *
     * @param  string  $apiKey  The API key for authentication
     * @param  array<string, mixed>  $options  Optional configuration options
     *
     * @throws InvalidArgumentException
     */
    public function __construct(string $apiKey, array $options = [])
    {
        if (empty($apiKey)) {
            throw new InvalidArgumentException('API key cannot be empty');
        }

        $this->apiKey = $apiKey;
        $this->baseUrl = isset($options['base_url']) && is_string($options['base_url'])
            ? $options['base_url']
            : 'https://api.logzai.com';
        $this->options = $options;
    }

    /**
     * Get the API key
     */
    public function getApiKey(): string
    {
        return $this->apiKey;
    }

    /**
     * Get the base URL
     */
    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    /**
     * Get configuration options
     *
     * @return array<string, mixed>
     */
    public function getOptions(): array
    {
        return $this->options;
    }
}
