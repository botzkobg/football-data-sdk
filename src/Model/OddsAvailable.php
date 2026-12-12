<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class OddsAvailable implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var float|null
     */
    public ?float $homeWin;
    /**
     * @var float|null
     */
    public ?float $draw;
    /**
     * @var float|null
     */
    public ?float $awayWin;
    public function definedProperties(): array
    {
        return ['homeWin' => 'homeWin', 'draw' => 'draw', 'awayWin' => 'awayWin'];
    }
}