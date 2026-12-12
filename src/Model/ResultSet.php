<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class ResultSet implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int
     */
    public int $count;
    /**
     * @var string
     */
    public string $competitions;
    /**
     * @var \DateTime
     */
    public \DateTime $first;
    /**
     * @var \DateTime
     */
    public \DateTime $last;
    /**
     * @var int
     */
    public int $played;
    /**
     * @var int
     */
    public int $wins;
    /**
     * @var int
     */
    public int $draws;
    /**
     * @var int
     */
    public int $losses;
    public function definedProperties(): array
    {
        return ['count' => 'count', 'competitions' => 'competitions', 'first' => 'first', 'last' => 'last', 'played' => 'played', 'wins' => 'wins', 'draws' => 'draws', 'losses' => 'losses'];
    }
}