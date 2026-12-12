<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class ResultSet implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $count;
    /**
     * @var string|null
     */
    public ?string $competitions;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $first;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $last;
    /**
     * @var int|null
     */
    public ?int $played;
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
        return ['count' => 'count', 'competitions' => 'competitions', 'first' => 'first', 'last' => 'last', 'played' => 'played', 'wins' => 'wins', 'draws' => 'draws', 'losses' => 'losses'];
    }
}