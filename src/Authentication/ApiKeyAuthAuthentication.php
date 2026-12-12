<?php

namespace ScoreWiz\FootballDataSdk\Authentication;

class ApiKeyAuthAuthentication implements \Jane\Component\OpenApiRuntime\Client\AuthenticationPlugin
{
    private $apiKey;
    public function __construct(string $apiKey)
    {
        $this->{'apiKey'} = $apiKey;
    }
    public function decorate(string $method, string $url, array &$options): void
    {
        $options['headers']['X-Auth-Token'] = $this->{'apiKey'};
    }
    public function getScope(): string
    {
        return 'ApiKeyAuth';
    }
}