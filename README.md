# football-data-sdk

A PHP client for the [football-data.org](https://www.football-data.org) v4 API: areas, competitions, standings, scorers, teams, persons and matches.

The client is generated with [JanePHP](https://github.com/janephp/janephp) from [`swagger.json`](swagger.json), an OpenAPI 3.1 spec of the API.

## Requirements

- PHP 8.5
- A football-data.org API token ([register for one](https://www.football-data.org/client/register)).

## Installation

```bash
composer require scorewiz/football-data-sdk
```

## Usage

Create the client with your API token. The SDK sends it as the `X-Auth-Token` header on every request:

```php
<?php

require 'vendor/autoload.php';

use Jane\Component\OpenApiRuntime\Client\Plugin\AuthenticationRegistry;
use ScoreWiz\FootballDataSdk\Authentication\ApiKeyAuthAuthentication;
use ScoreWiz\FootballDataSdk\Client;

$client = Client::create(null, [
    new AuthenticationRegistry([new ApiKeyAuthAuthentication('your-api-token')]),
]);

// The Premier League table on matchday 3 of the 2026 season.
$response = $client->getCompetitionStandings('PL', ['season' => 2026, 'matchday' => 3]);

foreach ($response->standings[0]->table as $row) {
    printf("%2d. %-25s %2d pts\n", $row->position, $row->team->name, $row->points);
}
```

Output:

```
 1. Manchester City FC         9 pts
 2. Arsenal FC                 9 pts
 3. Hull City AFC              7 pts
 ...
```

Filters go in the array of query parameters, under the names the API uses:

```php
// Matches played today across your competitions.
$matches = $client->listMatches(['status' => 'FINISHED'])->matches;

foreach ($matches as $match) {
    printf(
        "%s %d - %d %s\n",
        $match->homeTeam->shortName,
        $match->score->fullTime->home,
        $match->score->fullTime->away,
        $match->awayTeam->shortName,
    );
}
```

### Endpoints

| Method | Request |
|---|---|
| `listAreas()` | `GET /areas` |
| `getArea($id)` | `GET /areas/{id}` |
| `listCompetitions($filters)` | `GET /competitions` |
| `getCompetition($code)` | `GET /competitions/{code}` |
| `getCompetitionStandings($code, $filters)` | `GET /competitions/{code}/standings` |
| `getCompetitionMatches($code, $filters)` | `GET /competitions/{code}/matches` |
| `getCompetitionTeams($code, $filters)` | `GET /competitions/{code}/teams` |
| `getCompetitionScorers($code, $filters)` | `GET /competitions/{code}/scorers` |
| `listTeams($filters)` | `GET /teams` |
| `getTeam($id)` | `GET /teams/{id}` |
| `getTeamMatches($id, $filters)` | `GET /teams/{id}/matches` |
| `getPerson($id)` | `GET /persons/{id}` |
| `getPersonMatches($id, $filters)` | `GET /persons/{id}/matches` |
| `listMatches($filters)` | `GET /matches` |
| `getMatch($id)` | `GET /matches/{id}` |
| `getMatchHead2Head($id, $filters)` | `GET /matches/{id}/head2head` |

`$code` is a competition code such as `PL` or its numeric id. The filters each endpoint accepts are listed in the [API documentation](https://docs.football-data.org/general/v4/index.html).

### Errors

An error response throws an exception named after the method and the status, for example `GetCompetitionForbiddenException` for a 403 from `getCompetition()`. Each extends a common exception per status, so you can catch broadly or narrowly:

| Status | Common exception | Meaning |
|---|---|---|
| 400 | `BadRequestException` | A filter has the wrong type or format. |
| 403 | `ForbiddenException` | The resource is not in your plan. |
| 404 | `NotFoundException` | The resource does not exist. |
| 429 | `TooManyRequestsException` | You exceeded your request limit. |

The exceptions are in the `ScoreWiz\FootballDataSdk\Exception` namespace. Call `getError()` on one to get the API's error body:

```php
use ScoreWiz\FootballDataSdk\Exception\ForbiddenException;

try {
    $client->getCompetition('CLI');
} catch (ForbiddenException $e) {
    echo $e->getError()->message; // "The resource you are looking for is restricted ..."
}
```

### Missing fields

The API leaves some fields out instead of sending `null`. For example, `resultSet` has no `played` when it is empty. A field that is absent from the response stays uninitialized on the model, and reading it directly throws an `Error`. Read fields that can be missing with `??` or `isset()`:

```php
$played = $response->resultSet->played ?? null;
```

Fields the API sends as `null` read as `null` as usual.

### Free and paid plans

Some data depends on your football-data.org plan:

- **`odds`** on a match is an `OddsAvailable` (`homeWin`, `draw`, `awayWin`) with the Odds-Package, and an `OddsUnavailable` (`msg`) without it.
- **`aggregations`** from `getPersonMatches()` is a `PersonMatchAggregations` on paid plans and a message string otherwise.
- **Match detail** from `getMatch()` (goals, bookings, substitutions, lineups, statistics) is only returned on paid plans.

```php
use ScoreWiz\FootballDataSdk\Model\OddsAvailable;

$match = $client->getMatch(541000);

if ($match->odds instanceof OddsAvailable) {
    echo $match->odds->homeWin;
}
```

## Development

PHP and Composer run in Docker through the wrappers in `bin/local_env/`.

### Regenerating the SDK

Change the swagger.json then regenerate the code in `src/`:

```bash
bin/local_env/composer sdk:generate
```

The spec follows live API responses rather than the API documentation, where the two disagree. [docs/adr/0001-spec-follows-live-responses.md](docs/adr/0001-spec-follows-live-responses.md) explains why. Domain terms are defined in [GLOSSARY.md](GLOSSARY.md).

### Tests

```bash
bin/local_env/composer test
```

The tests in `test/` run every endpoint against faked HTTP responses: real API responses, trimmed, stored in `test/Fixtures/`. They make no network calls.
