<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Person implements AdditionalPropertiesInterface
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
    public ?string $firstName;
    /**
     * @var string|null
     */
    public ?string $lastName;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $dateOfBirth;
    /**
     * @var string|null
     */
    public ?string $countryOfBirth;
    /**
     * @var string|null
     */
    public ?string $nationality;
    /**
     * Broad role, e.g. Goalkeeper, Defence, Midfield, Offence.
     *
     * @var string|null
     */
    public ?string $section;
    /**
     * Position, e.g. Centre-Back, Midfield; often null.
     *
     * @var string|null
     */
    public ?string $position;
    /**
     * @var int|null
     */
    public ?int $shirtNumber;
    /**
     * @var Contract|null
     */
    public ?Contract $contract;
    /**
     * @var Team|null
     */
    public ?Team $currentTeam;
    /**
     * @var \DateTime|null
     */
    public ?\DateTime $lastUpdated;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'name' => 'name', 'firstName' => 'firstName', 'lastName' => 'lastName', 'dateOfBirth' => 'dateOfBirth', 'countryOfBirth' => 'countryOfBirth', 'nationality' => 'nationality', 'section' => 'section', 'position' => 'position', 'shirtNumber' => 'shirtNumber', 'contract' => 'contract', 'currentTeam' => 'currentTeam', 'lastUpdated' => 'lastUpdated'];
    }
}