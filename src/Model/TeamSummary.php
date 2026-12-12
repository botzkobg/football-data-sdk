<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class TeamSummary implements AdditionalPropertiesInterface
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
     * @var string
     */
    public string $shortName;
    /**
     * @var string
     */
    public string $tla;
    /**
     * @var string
     */
    public string $crest;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'name' => 'name', 'shortName' => 'shortName', 'tla' => 'tla', 'crest' => 'crest'];
    }
}