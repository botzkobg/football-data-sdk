<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class TeamSummary implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Null when the team is not known yet: a match in a later stage (e.g. a knockout round or final) whose participants are still to be decided.
     *
     * @var int|null
     */
    public ?int $id;
    /**
     * Null when the team is not known yet: a match in a later stage (e.g. a knockout round or final) whose participants are still to be decided.
     *
     * @var string|null
     */
    public ?string $name;
    /**
     * Null when the team is not known yet: a match in a later stage (e.g. a knockout round or final) whose participants are still to be decided.
     *
     * @var string|null
     */
    public ?string $shortName;
    /**
     * Null when the team is not known yet: a match in a later stage (e.g. a knockout round or final) whose participants are still to be decided; also for some small teams, which the API lists without one.
     *
     * @var string|null
     */
    public ?string $tla;
    /**
     * Null when the team is not known yet: a match in a later stage (e.g. a knockout round or final) whose participants are still to be decided; also for some small teams, which the API lists without one.
     *
     * @var string|null
     */
    public ?string $crest;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'name' => 'name', 'shortName' => 'shortName', 'tla' => 'tla', 'crest' => 'crest'];
    }
}