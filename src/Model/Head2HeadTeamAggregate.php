<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Head2HeadTeamAggregate implements AdditionalPropertiesInterface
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
     * @var int|null
     */
    public ?int $wins;
    /**
     * @var int|null
     */
    public ?int $draws;
    /**
     * @var int|null
     */
    public ?int $losses;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'name' => 'name', 'wins' => 'wins', 'draws' => 'draws', 'losses' => 'losses'];
    }
}