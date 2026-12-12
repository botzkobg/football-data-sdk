<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Team implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var AreaSummary|null
     */
    public ?AreaSummary $area;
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
    /**
     * @var string|null
     */
    public ?string $address;
    /**
     * @var string|null
     */
    public ?string $website;
    /**
     * @var int|null
     */
    public ?int $founded;
    /**
     * @var string|null
     */
    public ?string $clubColors;
    /**
     * @var string|null
     */
    public ?string $venue;
    /**
     * @var list<CompetitionSummary>|null
     */
    public ?array $runningCompetitions;
    /**
     * @var Person|null
     */
    public ?Person $coach;
    /**
     * @var list<Person>|null
     */
    public ?array $squad;
    /**
     * @var list<Person>|null
     */
    public ?array $staff;
    /**
     * @var Contract|null
     */
    public ?Contract $contract;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $lastUpdated;
    public function definedProperties(): array
    {
        return ['area' => 'area', 'id' => 'id', 'name' => 'name', 'shortName' => 'shortName', 'tla' => 'tla', 'crest' => 'crest', 'address' => 'address', 'website' => 'website', 'founded' => 'founded', 'clubColors' => 'clubColors', 'venue' => 'venue', 'runningCompetitions' => 'runningCompetitions', 'coach' => 'coach', 'squad' => 'squad', 'staff' => 'staff', 'contract' => 'contract', 'lastUpdated' => 'lastUpdated'];
    }
}