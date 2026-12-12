<?php

declare(strict_types=1);

namespace ScoreWiz\FootballDataSdk\Test\Endpoint;

use Closure;
use PHPUnit\Framework\Attributes\DataProvider;
use ScoreWiz\FootballDataSdk\Client;
use ScoreWiz\FootballDataSdk\Exception;
use ScoreWiz\FootballDataSdk\Test\ApiTestCase;

final class ErrorResponsesTest extends ApiTestCase
{
    /**
     * @return iterable<string, array{Closure(Client): mixed, string}>
     */
    public static function endpoints(): iterable
    {
        yield 'listAreas'               => [static fn (Client $c) => $c->listAreas(), 'ListAreas'];
        yield 'getArea'                 => [static fn (Client $c) => $c->getArea(1), 'GetArea'];
        yield 'listCompetitions'        => [static fn (Client $c) => $c->listCompetitions(), 'ListCompetitions'];
        yield 'getCompetition'          => [static fn (Client $c) => $c->getCompetition('XX'), 'GetCompetition'];
        yield 'getCompetitionStandings' => [static fn (Client $c) => $c->getCompetitionStandings('XX'), 'GetCompetitionStandings'];
        yield 'getCompetitionMatches'   => [static fn (Client $c) => $c->getCompetitionMatches('XX'), 'GetCompetitionMatches'];
        yield 'getCompetitionTeams'     => [static fn (Client $c) => $c->getCompetitionTeams('XX'), 'GetCompetitionTeams'];
        yield 'getCompetitionScorers'   => [static fn (Client $c) => $c->getCompetitionScorers('XX'), 'GetCompetitionScorers'];
        yield 'listTeams'               => [static fn (Client $c) => $c->listTeams(), 'ListTeams'];
        yield 'getTeam'                 => [static fn (Client $c) => $c->getTeam(1), 'GetTeam'];
        yield 'getTeamMatches'          => [static fn (Client $c) => $c->getTeamMatches(1), 'GetTeamMatches'];
        yield 'getPerson'               => [static fn (Client $c) => $c->getPerson(1), 'GetPerson'];
        yield 'getPersonMatches'        => [static fn (Client $c) => $c->getPersonMatches(1), 'GetPersonMatches'];
        yield 'listMatches'             => [static fn (Client $c) => $c->listMatches(), 'ListMatches'];
        yield 'getMatch'                => [static fn (Client $c) => $c->getMatch(1), 'GetMatch'];
        yield 'getMatchHead2Head'       => [static fn (Client $c) => $c->getMatchHead2Head(1), 'GetMatchHead2Head'];
    }

    /**
     * @param Closure(Client): mixed $call
     */
    #[DataProvider('endpoints')]
    public function testNotFoundThrowsTheEndpointsNotFoundException(Closure $call, string $operation): void
    {
        $client = $this->clientReturning('error_404.json', 404);

        try {
            $call($client);
            self::fail('Expected a not-found exception.');
        } catch (Exception\NotFoundException $e) {
            self::assertSame('ScoreWiz\FootballDataSdk\Exception\\' . $operation . 'NotFoundException', $e::class);
            self::assertSame(404, $e->getError()->error);
            // The 404 body has no message key: absent fields stay uninitialized, so read them with isset() or ??.
            self::assertFalse(isset($e->getError()->message));
        }
    }

    public function testBadRequestCarriesTheMessageAndErrorCode(): void
    {
        $client = $this->clientReturning('error_400.json', 400);

        try {
            $client->getMatch(0);
            self::fail('Expected a bad-request exception.');
        } catch (Exception\GetMatchBadRequestException $e) {
            self::assertSame(400, $e->getError()->errorCode);
            self::assertSame("Argument 'id' is expected to be an integer in a specified range.", $e->getError()->message);
            self::assertSame(400, $e->getResponse()->getStatusCode());
        }
    }

    public function testForbiddenCarriesTheMessageAndErrorCode(): void
    {
        $client = $this->clientReturning('error_403.json', 403);

        try {
            $client->getCompetition('CLI');
            self::fail('Expected a forbidden exception.');
        } catch (Exception\GetCompetitionForbiddenException $e) {
            self::assertSame(403, $e->getError()->errorCode);
            self::assertStringStartsWith('The resource you are looking for is restricted', $e->getError()->message);
        }
    }
}
