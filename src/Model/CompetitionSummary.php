<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class CompetitionSummary implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int
     */
    public int $id;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var string|null
     */
    public ?string $code;
    /**
     * @var CompetitionType
     */
    public CompetitionType $type;
    /**
     * @var string|null
     */
    public ?string $emblem;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'name' => 'name', 'code' => 'code', 'type' => 'type', 'emblem' => 'emblem'];
    }
}