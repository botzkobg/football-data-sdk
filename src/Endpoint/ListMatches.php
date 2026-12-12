<?php

namespace ScoreWiz\FootballDataSdk\Endpoint;

class ListMatches extends \ScoreWiz\FootballDataSdk\Runtime\Client\BaseEndpoint implements \ScoreWiz\FootballDataSdk\Runtime\Client\Endpoint
{
    /**
     * @param array{
     *    "ids"?: string, //Comma-separated match ids.
     *    "date"?: string, //A single day (yyyy-MM-dd).
     *    "dateFrom"?: string, //Start date (yyyy-MM-dd); use with dateTo.
     *    "dateTo"?: string, //End date (yyyy-MM-dd), exclusive; use with dateFrom.
     *    "status"?: string, //Match status. LIVE combines IN_PLAY and PAUSED.
     *    "competitions"?: string, //Comma-separated competition codes or ids, e.g. PL,FAC.
     * } $queryParameters
     */
    public function __construct(array $queryParameters = [])
    {
        $this->queryParameters = $queryParameters;
    }
    use \ScoreWiz\FootballDataSdk\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/matches';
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
        $optionsResolver->setDefined(['ids', 'date', 'dateFrom', 'dateTo', 'status', 'competitions']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('ids', ['string']);
        $optionsResolver->addAllowedTypes('date', ['string']);
        $optionsResolver->addAllowedTypes('dateFrom', ['string']);
        $optionsResolver->addAllowedTypes('dateTo', ['string']);
        $optionsResolver->addAllowedTypes('status', ['string']);
        $optionsResolver->addAllowedTypes('competitions', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListMatchesBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListMatchesForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListMatchesNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListMatchesTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\ListMatchesResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\ListMatchesResponse', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\ListMatchesBadRequestException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\ListMatchesForbiddenException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\ListMatchesNotFoundException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ScoreWiz\FootballDataSdk\Exception\ListMatchesTooManyRequestsException($serializer->deserialize($body, 'ScoreWiz\FootballDataSdk\Model\Error', 'json'), $response);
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
        return \ScoreWiz\FootballDataSdk\Model\ListMatchesResponse::class;
    }
}