<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class TeamSummary implements AdditionalPropertiesInterface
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
    public function definedProperties(): array
    {
        return ['id' => 'id', 'name' => 'name', 'shortName' => 'shortName', 'tla' => 'tla', 'crest' => 'crest'];
    }
}