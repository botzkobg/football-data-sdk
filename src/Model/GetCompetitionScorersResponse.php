<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class GetCompetitionScorersResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int|null
     */
    public ?int $count;
    /**
     * @var GetCompetitionScorersFilters|null
     */
    public ?GetCompetitionScorersFilters $filters;
    /**
     * @var CompetitionSummary|null
     */
    public ?CompetitionSummary $competition;
    /**
     * @var Season|null
     */
    public ?Season $season;
    /**
     * @var list<Scorer>|null
     */
    public ?array $scorers;
    public function definedProperties(): array
    {
        return ['count' => 'count', 'filters' => 'filters', 'competition' => 'competition', 'season' => 'season', 'scorers' => 'scorers'];
    }
}