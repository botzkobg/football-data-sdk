<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Standing implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Known values: FINAL, THIRD_PLACE, SEMI_FINALS, QUARTER_FINALS, LAST_16, LAST_32, LAST_64, ROUND_4, ROUND_3, ROUND_2, ROUND_1, GROUP_STAGE, LEAGUE_STAGE, PRELIMINARY_ROUND, QUALIFICATION, QUALIFICATION_ROUND_1, QUALIFICATION_ROUND_2, QUALIFICATION_ROUND_3, PLAYOFF_ROUND_1, PLAYOFF_ROUND_2, PLAYOFFS, REGULAR_SEASON, CLAUSURA, APERTURA, CHAMPIONSHIP, CHAMPIONSHIP_ROUND, RELEGATION, RELEGATION_ROUND.
     *
     * @var string|null
     */
    public ?string $stage;
    /**
     * Known values: TOTAL, HOME, AWAY.
     *
     * @var string|null
     */
    public ?string $type;
    /**
     * Known values: GROUP_A, GROUP_B, GROUP_C, GROUP_D, GROUP_E, GROUP_F, GROUP_G, GROUP_H, GROUP_I, GROUP_J, GROUP_K, GROUP_L.
     *
     * @var string|null
     */
    public ?string $group;
    /**
     * @var list<TableRow>|null
     */
    public ?array $table;
    public function definedProperties(): array
    {
        return ['stage' => 'stage', 'type' => 'type', 'group' => 'group', 'table' => 'table'];
    }
}