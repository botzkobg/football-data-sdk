<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Season implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int
     */
    public int $id;
    /**
     * @var \DateTime
     */
    public \DateTime $startDate;
    /**
     * @var \DateTime
     */
    public \DateTime $endDate;
    /**
     * @var int|null
     */
    public ?int $currentMatchday;
    /**
     * @var TeamSummary|null
     */
    public ?TeamSummary $winner;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'startDate' => 'startDate', 'endDate' => 'endDate', 'currentMatchday' => 'currentMatchday', 'winner' => 'winner'];
    }
}