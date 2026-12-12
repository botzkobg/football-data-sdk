<?php

namespace ScoreWiz\FootballDataSdk\Endpoint;

class GetCompetitionStandings extends \ScoreWiz\FootballDataSdk\Runtime\Client\BaseEndpoint implements \ScoreWiz\FootballDataSdk\Runtime\Client\Endpoint
{
    protected $code;
    /**
     * @param string $code Competition code (e.g. PL) or numeric id.
     * @param array{
     *    "season"?: int, //Starting year of the season, e.g. 2026.
     *    "matchday"?: int, //Matchday number.
     *    "date"?: string, //A single day (yyyy-MM-dd).
     * } $queryParameters
     */
    public function __construct(string $code, array $queryParameters = [])
    {
        $this->code = $code;
        $this->queryParameters = $queryParameters;
    }
    use \ScoreWiz\FootballDataSdk\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{code}'], [rawurlencode($this->code)], '/competitions/{code}/standings');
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
        $optionsResolver->setDefined(['season', 'matchday', 'date']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('season', ['int']);
        $optionsResolver->addAllowedTypes('matchday', ['int']);
        $optionsResolver->addAllowedTypes('date', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionStandingsBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionStandingsForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionStandingsNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionStandingsTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\GetCompetitionStandingsResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\GetCompetitionStandingsResponse', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetCompetitionStandingsBadRequestException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetCompetitionStandingsForbiddenException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetCompetitionStandingsNotFoundException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetCompetitionStandingsTooManyRequestsException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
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
        return \ScoreWiz\FootballDataSdk\Model\GetCompetitionStandingsResponse::class;
    }
}