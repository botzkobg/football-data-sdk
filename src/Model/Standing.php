<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Standing implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var Stage|null
     */
    public ?Stage $stage;
    /**
     * Known values: TOTAL, HOME, AWAY.
     *
     * @var string|null
     */
    public ?string $type;
    /**
     * @var Group|null
     */
    public ?Group $group;
    /**
     * @var list<TableRow>|null
     */
    public ?array $table;
    public function definedProperties(): array
    {
        return ['stage' => 'stage', 'type' => 'type', 'group' => 'group', 'table' => 'table'];
    }
}