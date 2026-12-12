<?php

namespace ScoreWiz\FootballDataSdk\Endpoint;

class GetCompetitionMatches extends \ScoreWiz\FootballDataSdk\Runtime\Client\BaseEndpoint implements \ScoreWiz\FootballDataSdk\Runtime\Client\Endpoint
{
    protected $code;
    /**
     * @param string $code Competition code (e.g. PL) or numeric id.
     * @param array{
     *    "season"?: int, //Starting year of the season, e.g. 2026.
     *    "matchday"?: int, //Matchday number.
     *    "status"?: string, //Match status. LIVE combines IN_PLAY and PAUSED.
     *    "dateFrom"?: string, //Start date (yyyy-MM-dd); use with dateTo.
     *    "dateTo"?: string, //End date (yyyy-MM-dd), exclusive; use with dateFrom.
     *    "stage"?: string, //Stage of the season.
     *    "group"?: string, //Group.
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
        return str_replace(['{code}'], [rawurlencode($this->code)], '/competitions/{code}/matches');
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
        $optionsResolver->setDefined(['season', 'matchday', 'status', 'dateFrom', 'dateTo', 'stage', 'group']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('season', ['int']);
        $optionsResolver->addAllowedTypes('matchday', ['int']);
        $optionsResolver->addAllowedTypes('status', ['string']);
        $optionsResolver->addAllowedTypes('dateFrom', ['string']);
        $optionsResolver->addAllowedTypes('dateTo', ['string']);
        $optionsResolver->addAllowedTypes('stage', ['string']);
        $optionsResolver->addAllowedTypes('group', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionMatchesBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionMatchesForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionMatchesNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionMatchesTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesResponse', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetCompetitionMatchesBadRequestException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetCompetitionMatchesForbiddenException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetCompetitionMatchesNotFoundException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\GetCompetitionMatchesTooManyRequestsException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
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
        return \ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesResponse::class;
    }
}