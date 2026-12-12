<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Contract implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Year and month, e.g. 2019-07.
     *
     * @var string|null
     */
    public ?string $start;
    /**
     * Year and month, e.g. 2024-06.
     *
     * @var string|null
     */
    public ?string $until;
    public function definedProperties(): array
    {
        return ['start' => 'start', 'until' => 'until'];
    }
}