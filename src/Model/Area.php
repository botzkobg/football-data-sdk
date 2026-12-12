<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Area implements AdditionalPropertiesInterface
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
    public ?string $code;
    /**
     * @var string|null
     */
    public ?string $countryCode;
    /**
     * @var string|null
     */
    public ?string $flag;
    /**
     * @var int|null
     */
    public ?int $parentAreaId;
    /**
     * @var string|null
     */
    public ?string $parentArea;
    /**
     * @var list<Area>|null
     */
    public ?array $childAreas;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'name' => 'name', 'code' => 'code', 'countryCode' => 'countryCode', 'flag' => 'flag', 'parentAreaId' => 'parentAreaId', 'parentArea' => 'parentArea', 'childAreas' => 'childAreas'];
    }
}