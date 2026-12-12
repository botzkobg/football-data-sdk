<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Season implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $id;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $startDate;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $endDate;
    /**
     * @var int|null
     */
    public ?int $currentMatchday;
    /**
     * @var Team|null
     */
    public ?Team $winner;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'startDate' => 'startDate', 'endDate' => 'endDate', 'currentMatchday' => 'currentMatchday', 'winner' => 'winner'];
    }
}