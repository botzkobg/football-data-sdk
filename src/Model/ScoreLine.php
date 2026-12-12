<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class ScoreLine implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $home;
    /**
     * @var int|null
     */
    public ?int $away;
    public function definedProperties(): array
    {
        return ['home' => 'home', 'away' => 'away'];
    }
}