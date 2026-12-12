<?php

declare(strict_types=1);

namespace ScoreWiz\FootballDataSdk\Test\Endpoint;

use ScoreWiz\FootballDataSdk\Model\GetPersonMatchesResponse;
use ScoreWiz\FootballDataSdk\Model\Person;
use ScoreWiz\FootballDataSdk\Test\ApiTestCase;

final class PersonEndpointsTest extends ApiTestCase
{
    public function testGetPerson(): void
    {
        $person = $this->clientReturning('person.json')->getPerson(16275);

        $this->assertRequested('https://api.football-data.org/v4/persons/16275');
        self::assertInstanceOf(Person::class, $person);
        self::assertSame('Djibril Sow', $person->name);
        self::assertSame('1997-02-06', $person->dateOfBirth->format('Y-m-d'));
        self::assertSame('Midfield', $person->section);
        self::assertSame('Midfield', $person->position);
        self::assertSame(15, $person->shirtNumber);

        $team = $person->currentTeam;
        self::assertSame('SUI', $team->tla);
        self::assertNull($team->venue);
        self::assertSame([], $team->runningCompetitions);
        self::assertSame('2018-09', $team->contract->start);
        self::assertNull($team->contract->until);
    }

    public function testGetPersonMatches(): void
    {
        $response = $this->clientReturning('person_matches.json')
            ->getPersonMatches(16275, ['limit' => 5, 'lineup' => 'STARTING', 'e' => 'GOAL']);

        $this->assertRequested('https://api.football-data.org/v4/persons/16275/matches?limit=5&lineup=STARTING&e=GOAL');
        self::assertInstanceOf(GetPersonMatchesResponse::class, $response);
        self::assertSame(5, $response->filters->limit);
        self::assertSame(0, $response->filters->offset);
        self::assertSame('SA', $response->resultSet->competitions);

        // Without a paid plan the API sends a message string instead of the aggregations object.
        self::assertSame(
            'As this a CPU intensive operation, this is only available for paid subscriptions.',
            $response->aggregations,
        );

        self::assertNull($response->person->position);
        self::assertNull($response->person->shirtNumber);
        self::assertSame('Genoa CFC', $response->matches[0]->homeTeam->name);
    }
}
