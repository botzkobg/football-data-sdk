<?php

declare(strict_types=1);

namespace ScoreWiz\FootballDataSdk\Test;

use Jane\Component\OpenApiRuntime\Client\Plugin\AuthenticationRegistry;
use PHPUnit\Framework\TestCase;
use ScoreWiz\FootballDataSdk\Authentication\ApiKeyAuthAuthentication;
use ScoreWiz\FootballDataSdk\Client;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * Runs the generated client against a faked HTTP response loaded from test/Fixtures.
 *
 * The fixtures are real football-data.org v4 responses with long arrays trimmed. A few are hand-built in
 * the same shape to cover cases the real ones lack; the tests using them say so in their docblock.
 */
abstract class ApiTestCase extends TestCase
{
    protected const string API_TOKEN = 'test-token';

    private ?MockResponse $response = null;

    protected function clientReturning(string $fixture, int $status = 200): Client
    {
        $this->response = new MockResponse(self::fixture($fixture), [
            'http_code'        => $status,
            'response_headers' => [
                'content-type'                => 'application/json;charset=UTF-8',
                'x-api-version'               => 'v4',
                'x-authenticated-client'      => 'Terry',
                'x-requests-available-minute' => '7',
                'x-requestcounter-reset'      => '17',
            ],
        ]);

        return Client::create(
            new MockHttpClient($this->response),
            [new AuthenticationRegistry([new ApiKeyAuthAuthentication(self::API_TOKEN)])],
        );
    }

    /**
     * Asserts the one request sent: a GET to the given URL, authenticated with X-Auth-Token.
     */
    protected function assertRequested(string $expectedUrl): void
    {
        self::assertNotNull($this->response, 'clientReturning() was not called.');
        self::assertSame('GET', $this->response->getRequestMethod());
        self::assertSame($expectedUrl, $this->response->getRequestUrl());
        self::assertSame(
            ['X-Auth-Token: ' . self::API_TOKEN],
            $this->response->getRequestOptions()['normalized_headers']['x-auth-token'] ?? null,
        );
    }

    protected static function fixture(string $name): string
    {
        $contents = file_get_contents(__DIR__ . '/Fixtures/' . $name);
        self::assertIsString($contents, "Fixture $name not found.");

        return $contents;
    }
}
