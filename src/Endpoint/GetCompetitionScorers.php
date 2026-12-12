<?php

namespace ScoreWiz\FootballDataSdk\Endpoint;

class GetCompetitionScorers extends \ScoreWiz\FootballDataSdk\Runtime\Client\BaseEndpoint implements \ScoreWiz\FootballDataSdk\Runtime\Client\Endpoint
{
    protected $code;
    /**
     * @param string $code Competition code (e.g. PL) or numeric id.
     * @param array{
     *    "season"?: int, //Starting year of the season, e.g. 2026.
     *    "matchday"?: int, //Matchday number.
     *    "limit"?: int, //Maximum number of results.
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
        return str_replace(['{code}'], [rawurlencode($this->code)], '/competitions/{code}/scorers');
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
        $optionsResolver->setDefined(['season', 'matchday', 'limit']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('season', ['int']);
        $optionsResolver->addAllowedTypes('matchday', ['int']);
        $optionsResolver->addAllowedTypes('limit', ['int']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionScorersBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionScorersForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionScorersNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionScorersTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersResponse', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetCompetitionScorersBadRequestException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetCompetitionScorersForbiddenException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetCompetitionScorersNotFoundException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetCompetitionScorersTooManyRequestsException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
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
        return \ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersResponse::class;
    }
}