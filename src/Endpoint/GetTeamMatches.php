<?php

namespace ScoreWiz\FootballDataSdk\Endpoint;

class GetTeamMatches extends \ScoreWiz\FootballDataSdk\Runtime\Client\BaseEndpoint implements \ScoreWiz\FootballDataSdk\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * @param int $id Team id.
     * @param array{
     *    "dateFrom"?: string, //Start date (yyyy-MM-dd); use with dateTo.
     *    "dateTo"?: string, //End date (yyyy-MM-dd), exclusive; use with dateFrom.
     *    "season"?: int, //Starting year of the season, e.g. 2026.
     *    "competitions"?: string, //Comma-separated competition codes or ids, e.g. PL,FAC.
     *    "status"?: string, //Match status. LIVE combines IN_PLAY and PAUSED.
     *    "venue"?: string, //Only home or away matches.
     *    "limit"?: int, //Maximum number of results.
     * } $queryParameters
     */
    public function __construct(int $id, array $queryParameters = [])
    {
        $this->id = $id;
        $this->queryParameters = $queryParameters;
    }
    use \ScoreWiz\FootballDataSdk\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode((string) $this->id)], '/teams/{id}/matches');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['dateFrom', 'dateTo', 'season', 'competitions', 'status', 'venue', 'limit']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('dateFrom', ['string']);
        $optionsResolver->addAllowedTypes('dateTo', ['string']);
        $optionsResolver->addAllowedTypes('season', ['int']);
        $optionsResolver->addAllowedTypes('competitions', ['string']);
        $optionsResolver->addAllowedTypes('status', ['string']);
        $optionsResolver->addAllowedTypes('venue', ['string']);
        $optionsResolver->addAllowedTypes('limit', ['int']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetTeamMatchesBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetTeamMatchesForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetTeamMatchesNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetTeamMatchesTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\GetTeamMatchesResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\GetTeamMatchesResponse', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetTeamMatchesBadRequestException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetTeamMatchesForbiddenException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetTeamMatchesNotFoundException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetTeamMatchesTooManyRequestsException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        throw new \ScoreWiz\FootballDataSdk\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return ['ApiKeyAuth'];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Eager->value;
    }
    public function getTargetClass(): ?string
    {
        return \ScoreWiz\FootballDataSdk\Model\GetTeamMatchesResponse::class;
    }
}