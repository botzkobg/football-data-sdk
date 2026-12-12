<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class MatchTeam implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $id;
    /**
     * @var string|null
     */
    public ?string $name;
    /**
     * @var string|null
     */
    public ?string $shortName;
    /**
     * @var string|null
     */
    public ?string $tla;
    /**
     * @var string|null
     */
    public ?string $crest;
    /**
     * @var Person|null
     */
    public ?Person $coach;
    /**
     * @var int|null
     */
    public ?int $leagueRank;
    /**
     * @var string|null
     */
    public ?string $formation;
    /**
     * @var list<Person>|null
     */
    public ?array $lineup;
    /**
     * @var list<Person>|null
     */
    public ?array $bench;
    /**
     * @var MatchTeamStatistics|null
     */
    public ?MatchTeamStatistics $statistics;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'name' => 'name', 'shortName' => 'shortName', 'tla' => 'tla', 'crest' => 'crest', 'coach' => 'coach', 'leagueRank' => 'leagueRank', 'formation' => 'formation', 'lineup' => 'lineup', 'bench' => 'bench', 'statistics' => 'statistics'];
    }
}