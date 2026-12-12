<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Referee implements AdditionalPropertiesInterface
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
     * Known values: REFEREE, ASSISTANT_REFEREE_N1, ASSISTANT_REFEREE_N2, ASSISTANT_REFEREE_N3, FOURTH_OFFICIAL, VIDEO_ASSISTANT_REFEREE_N1, VIDEO_ASSISTANT_REFEREE_N2, VIDEO_ASSISTANT_REFEREE_N3.
     *
     * @var string|null
     */
    public ?string $type;
    /**
     * @var string|null
     */
    public ?string $nationality;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'name' => 'name', 'type' => 'type', 'nationality' => 'nationality'];
    }
}