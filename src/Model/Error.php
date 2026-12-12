<?php

namespace ScoreWiz\FootballDataSdk\Model;

use ScoreWiz\FootballDataSdk\Runtime\AdditionalAndPatternProperties;
use ScoreWiz\FootballDataSdk\Runtime\AdditionalPropertiesInterface;
class Error implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|null
     */
    public ?string $message;
    /**
     * @var int|null
     */
    public ?int $errorCode;
    /**
     * @var int|string|null
     */
    public $error;
    public function definedProperties(): array
    {
        return ['message' => 'message', 'errorCode' => 'errorCode', 'error' => 'error'];
    }
}