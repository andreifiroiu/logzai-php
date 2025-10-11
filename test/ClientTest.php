<?php

declare(strict_types=1);

namespace LogzAI\Tests;

use InvalidArgumentException;
use LogzAI\Client;
use PHPUnit\Framework\TestCase;

/**
 * Test case for the Client class
 */
class ClientTest extends TestCase
{
    public function test_constructor_with_valid_api_key(): void
    {
        $client = new Client('test-api-key');

        $this->assertInstanceOf(Client::class, $client);
        $this->assertEquals('test-api-key', $client->getApiKey());
    }

    public function test_constructor_with_empty_api_key_throws_exception(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('API key cannot be empty');

        new Client('');
    }

    public function test_constructor_with_custom_base_url(): void
    {
        $client = new Client('test-api-key', ['base_url' => 'https://custom.example.com']);

        $this->assertEquals('https://custom.example.com', $client->getBaseUrl());
    }

    public function test_constructor_with_default_base_url(): void
    {
        $client = new Client('test-api-key');

        $this->assertEquals('https://api.logzai.com', $client->getBaseUrl());
    }

    public function test_get_options(): void
    {
        $options = ['base_url' => 'https://custom.example.com', 'timeout' => 30];
        $client = new Client('test-api-key', $options);

        $this->assertEquals($options, $client->getOptions());
    }
}
