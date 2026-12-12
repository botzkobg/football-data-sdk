<?php

namespace ScoreWiz\FootballDataSdk;

class Client extends \ScoreWiz\FootballDataSdk\Runtime\Client\Client
{
    /**
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListAreasBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListAreasForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListAreasNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListAreasTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\ListAreasResponse
     */
    public function listAreas()
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\ListAreas());
    }
    /**
     * @param int $id Area id.
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetAreaBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetAreaForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetAreaNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetAreaTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\Area
     */
    public function getArea(int $id)
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\GetArea($id));
    }
    /**
     * @param array{
     *    "areas"?: string, //Comma-separated area ids, e.g. 2016,2023.
     * } $queryParameters
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListCompetitionsBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListCompetitionsForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListCompetitionsNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListCompetitionsTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\ListCompetitionsResponse
     */
    public function listCompetitions(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\ListCompetitions($queryParameters));
    }
    /**
     * @param string $code Competition code (e.g. PL) or numeric id.
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\Competition
     */
    public function getCompetition(string $code)
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\GetCompetition($code));
    }
    /**
     * @param string $code Competition code (e.g. PL) or numeric id.
     * @param array{
     *    "season"?: int, //Starting year of the season, e.g. 2026.
     *    "matchday"?: int, //Matchday number.
     *    "date"?: string, //A single day (yyyy-MM-dd).
     * } $queryParameters
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionStandingsBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionStandingsForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionStandingsNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionStandingsTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\GetCompetitionStandingsResponse
     */
    public function getCompetitionStandings(string $code, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\GetCompetitionStandings($code, $queryParameters));
    }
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
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionMatchesBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionMatchesForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionMatchesNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionMatchesTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesResponse
     */
    public function getCompetitionMatches(string $code, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\GetCompetitionMatches($code, $queryParameters));
    }
    /**
     * @param string $code Competition code (e.g. PL) or numeric id.
     * @param array{
     *    "season"?: int, //Starting year of the season, e.g. 2026.
     * } $queryParameters
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionTeamsBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionTeamsForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionTeamsNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionTeamsTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\GetCompetitionTeamsResponse
     */
    public function getCompetitionTeams(string $code, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\GetCompetitionTeams($code, $queryParameters));
    }
    /**
     * @param string $code Competition code (e.g. PL) or numeric id.
     * @param array{
     *    "season"?: int, //Starting year of the season, e.g. 2026.
     *    "matchday"?: int, //Matchday number.
     *    "limit"?: int, //Maximum number of results.
     * } $queryParameters
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionScorersBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionScorersForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionScorersNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetCompetitionScorersTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\GetCompetitionScorersResponse
     */
    public function getCompetitionScorers(string $code, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\GetCompetitionScorers($code, $queryParameters));
    }
    /**
     * @param array{
     *    "limit"?: int, //Maximum number of results.
     *    "offset"?: int, //Number of results to skip.
     * } $queryParameters
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListTeamsBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListTeamsForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListTeamsNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListTeamsTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\ListTeamsResponse
     */
    public function listTeams(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\ListTeams($queryParameters));
    }
    /**
     * @param int $id Team id.
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetTeamBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetTeamForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetTeamNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetTeamTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\Team
     */
    public function getTeam(int $id)
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\GetTeam($id));
    }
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
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetTeamMatchesBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetTeamMatchesForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetTeamMatchesNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetTeamMatchesTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\GetTeamMatchesResponse
     */
    public function getTeamMatches(int $id, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\GetTeamMatches($id, $queryParameters));
    }
    /**
     * @param int $id Person id.
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetPersonBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetPersonForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetPersonNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetPersonTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\Person
     */
    public function getPerson(int $id)
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\GetPerson($id));
    }
    /**
     * @param int $id Person id.
     * @param array{
     *    "lineup"?: string, //Only matches started or on the bench.
     *    "e"?: string, //Only matches with this event for the person.
     *    "dateFrom"?: string, //Start date (yyyy-MM-dd); use with dateTo.
     *    "dateTo"?: string, //End date (yyyy-MM-dd), exclusive; use with dateFrom.
     *    "competitions"?: string, //Comma-separated competition codes or ids, e.g. PL,FAC.
     *    "limit"?: int, //Maximum number of results.
     *    "offset"?: int, //Number of results to skip.
     * } $queryParameters
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetPersonMatchesBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetPersonMatchesForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetPersonMatchesNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetPersonMatchesTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\GetPersonMatchesResponse
     */
    public function getPersonMatches(int $id, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\GetPersonMatches($id, $queryParameters));
    }
    /**
     * @param array{
     *    "ids"?: string, //Comma-separated match ids.
     *    "date"?: string, //A single day (yyyy-MM-dd).
     *    "dateFrom"?: string, //Start date (yyyy-MM-dd); use with dateTo.
     *    "dateTo"?: string, //End date (yyyy-MM-dd), exclusive; use with dateFrom.
     *    "status"?: string, //Match status. LIVE combines IN_PLAY and PAUSED.
     *    "competitions"?: string, //Comma-separated competition codes or ids, e.g. PL,FAC.
     * } $queryParameters
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListMatchesBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListMatchesForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListMatchesNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\ListMatchesTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\ListMatchesResponse
     */
    public function listMatches(array $queryParameters = [])
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\ListMatches($queryParameters));
    }
    /**
     * @param int $id Match id.
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetMatchBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetMatchForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetMatchNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetMatchTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\MatchDetail
     */
    public function getMatch(int $id)
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\GetMatch($id));
    }
    /**
     * @param int $id Match id.
     * @param array{
     *    "limit"?: int, //Maximum number of results.
     *    "dateFrom"?: string, //Start date (yyyy-MM-dd); use with dateTo.
     *    "dateTo"?: string, //End date (yyyy-MM-dd), exclusive; use with dateFrom.
     *    "competitions"?: string, //Comma-separated competition codes or ids, e.g. PL,FAC.
     * } $queryParameters
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetMatchHead2HeadBadRequestException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetMatchHead2HeadForbiddenException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetMatchHead2HeadNotFoundException
     * @throws \ScoreWiz\FootballDataSdk\Exception\GetMatchHead2HeadTooManyRequestsException
     * @throws \ScoreWiz\FootballDataSdk\Exception\BadResponseException
     *
     * @return \ScoreWiz\FootballDataSdk\Model\GetMatchHead2HeadResponse
     */
    public function getMatchHead2Head(int $id, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \ScoreWiz\FootballDataSdk\Endpoint\GetMatchHead2Head($id, $queryParameters));
    }
    /**
     * @param list<callable(\Symfony\Contracts\HttpClient\HttpClientInterface): \Symfony\Contracts\HttpClient\HttpClientInterface> $additionalPlugins HttpClientInterface decorator factories, applied left-to-right after the server URL decorator
     * @param list<\Symfony\Component\Serializer\Normalizer\NormalizerInterface|\Symfony\Component\Serializer\Normalizer\DenormalizerInterface> $additionalNormalizers
     */
    public static function create(?\Symfony\Contracts\HttpClient\HttpClientInterface $httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = [], bool $applyServerPlugins = true)
    {
        $plugins = [];
        if (null === $httpClient) {
            $httpClient = \Symfony\Component\HttpClient\HttpClient::create();
        }
        if ($applyServerPlugins) {
            $plugins[] = new \Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient('https://api.football-data.org/v4');
        }
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \ScoreWiz\FootballDataSdk\Normalizer\JaneObjectNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \ScoreWiz\FootballDataSdk\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}