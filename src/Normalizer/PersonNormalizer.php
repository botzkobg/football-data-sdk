<?php

namespace ScoreWiz\FootballDataSdk\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use ScoreWiz\FootballDataSdk\Runtime\Normalizer\CheckArray;
use ScoreWiz\FootballDataSdk\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class PersonNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\Person::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\Person::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\Person();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $value = $data['id'];
            if (is_int($data['id'])) {
                $value = $data['id'];
            } elseif (is_null($data['id'])) {
                $value = $data['id'];
            }
            $object->id = $value;
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
            unset($data['id']);
        }
        if (\array_key_exists('name', $data) && $data['name'] !== null) {
            $value_1 = $data['name'];
            if (is_string($data['name'])) {
                $value_1 = $data['name'];
            } elseif (is_null($data['name'])) {
                $value_1 = $data['name'];
            }
            $object->name = $value_1;
            unset($data['name']);
        }
        elseif (\array_key_exists('name', $data)) {
            $object->name = null;
            unset($data['name']);
        }
        if (\array_key_exists('firstName', $data) && $data['firstName'] !== null) {
            $value_2 = $data['firstName'];
            if (is_string($data['firstName'])) {
                $value_2 = $data['firstName'];
            } elseif (is_null($data['firstName'])) {
                $value_2 = $data['firstName'];
            }
            $object->firstName = $value_2;
            unset($data['firstName']);
        }
        elseif (\array_key_exists('firstName', $data)) {
            $object->firstName = null;
            unset($data['firstName']);
        }
        if (\array_key_exists('lastName', $data) && $data['lastName'] !== null) {
            $value_3 = $data['lastName'];
            if (is_string($data['lastName'])) {
                $value_3 = $data['lastName'];
            } elseif (is_null($data['lastName'])) {
                $value_3 = $data['lastName'];
            }
            $object->lastName = $value_3;
            unset($data['lastName']);
        }
        elseif (\array_key_exists('lastName', $data)) {
            $object->lastName = null;
            unset($data['lastName']);
        }
        if (\array_key_exists('dateOfBirth', $data) && $data['dateOfBirth'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d', $data['dateOfBirth']);
            if (false === $date) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['dateOfBirth'], 'Y-m-d');
            }
            $object->dateOfBirth = $date->setTime(0, 0, 0);
            unset($data['dateOfBirth']);
        }
        elseif (\array_key_exists('dateOfBirth', $data)) {
            $object->dateOfBirth = null;
            unset($data['dateOfBirth']);
        }
        if (\array_key_exists('countryOfBirth', $data) && $data['countryOfBirth'] !== null) {
            $value_4 = $data['countryOfBirth'];
            if (is_string($data['countryOfBirth'])) {
                $value_4 = $data['countryOfBirth'];
            } elseif (is_null($data['countryOfBirth'])) {
                $value_4 = $data['countryOfBirth'];
            }
            $object->countryOfBirth = $value_4;
            unset($data['countryOfBirth']);
        }
        elseif (\array_key_exists('countryOfBirth', $data)) {
            $object->countryOfBirth = null;
            unset($data['countryOfBirth']);
        }
        if (\array_key_exists('nationality', $data) && $data['nationality'] !== null) {
            $value_5 = $data['nationality'];
            if (is_string($data['nationality'])) {
                $value_5 = $data['nationality'];
            } elseif (is_null($data['nationality'])) {
                $value_5 = $data['nationality'];
            }
            $object->nationality = $value_5;
            unset($data['nationality']);
        }
        elseif (\array_key_exists('nationality', $data)) {
            $object->nationality = null;
            unset($data['nationality']);
        }
        if (\array_key_exists('section', $data) && $data['section'] !== null) {
            $value_6 = $data['section'];
            if (is_string($data['section'])) {
                $value_6 = $data['section'];
            } elseif (is_null($data['section'])) {
                $value_6 = $data['section'];
            }
            $object->section = $value_6;
            unset($data['section']);
        }
        elseif (\array_key_exists('section', $data)) {
            $object->section = null;
            unset($data['section']);
        }
        if (\array_key_exists('position', $data) && $data['position'] !== null) {
            $value_7 = $data['position'];
            if (is_string($data['position'])) {
                $value_7 = $data['position'];
            } elseif (is_null($data['position'])) {
                $value_7 = $data['position'];
            }
            $object->position = $value_7;
            unset($data['position']);
        }
        elseif (\array_key_exists('position', $data)) {
            $object->position = null;
            unset($data['position']);
        }
        if (\array_key_exists('shirtNumber', $data) && $data['shirtNumber'] !== null) {
            $value_8 = $data['shirtNumber'];
            if (is_int($data['shirtNumber'])) {
                $value_8 = $data['shirtNumber'];
            } elseif (is_null($data['shirtNumber'])) {
                $value_8 = $data['shirtNumber'];
            }
            $object->shirtNumber = $value_8;
            unset($data['shirtNumber']);
        }
        elseif (\array_key_exists('shirtNumber', $data)) {
            $object->shirtNumber = null;
            unset($data['shirtNumber']);
        }
        if (\array_key_exists('contract', $data) && $data['contract'] !== null) {
            $value_9 = $data['contract'];
            if (is_array($data['contract'])) {
                $value_9 = $this->denormalizer->denormalize($data['contract'], \ScoreWiz\FootballDataSdk\Model\Contract::class, 'json', $context);
            } elseif (is_null($data['contract'])) {
                $value_9 = $data['contract'];
            }
            $object->contract = $value_9;
            unset($data['contract']);
        }
        elseif (\array_key_exists('contract', $data)) {
            $object->contract = null;
            unset($data['contract']);
        }
        if (\array_key_exists('currentTeam', $data) && $data['currentTeam'] !== null) {
            $value_10 = $data['currentTeam'];
            if (is_array($data['currentTeam'])) {
                $value_10 = $this->denormalizer->denormalize($data['currentTeam'], \ScoreWiz\FootballDataSdk\Model\Team::class, 'json', $context);
            } elseif (is_null($data['currentTeam'])) {
                $value_10 = $data['currentTeam'];
            }
            $object->currentTeam = $value_10;
            unset($data['currentTeam']);
        }
        elseif (\array_key_exists('currentTeam', $data)) {
            $object->currentTeam = null;
            unset($data['currentTeam']);
        }
        if (\array_key_exists('lastUpdated', $data) && $data['lastUpdated'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sp', $data['lastUpdated']);
            if (false === $date_1) {
                throw new \ScoreWiz\FootballDataSdk\Runtime\Normalizer\InvalidDateException($data['lastUpdated'], 'Y-m-d\TH:i:sp');
            }
            $object->lastUpdated = $date_1;
            unset($data['lastUpdated']);
        }
        elseif (\array_key_exists('lastUpdated', $data)) {
            $object->lastUpdated = null;
            unset($data['lastUpdated']);
        }
        foreach ($data as $key => $value_11) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_11;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $value = $data->id;
            if (is_int($data->id)) {
                $value = $data->id;
            } elseif (is_null($data->id)) {
                $value = $data->id;
            }
            $dataArray['id'] = $value;
        }
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $value_1 = $data->name;
            if (is_string($data->name)) {
                $value_1 = $data->name;
            } elseif (is_null($data->name)) {
                $value_1 = $data->name;
            }
            $dataArray['name'] = $value_1;
        }
        if (array_key_exists('firstName', get_object_vars($data)) && null !== ($data->firstName ?? null)) {
            $value_2 = $data->firstName;
            if (is_string($data->firstName)) {
                $value_2 = $data->firstName;
            } elseif (is_null($data->firstName)) {
                $value_2 = $data->firstName;
            }
            $dataArray['firstName'] = $value_2;
        }
        if (array_key_exists('lastName', get_object_vars($data)) && null !== ($data->lastName ?? null)) {
            $value_3 = $data->lastName;
            if (is_string($data->lastName)) {
                $value_3 = $data->lastName;
            } elseif (is_null($data->lastName)) {
                $value_3 = $data->lastName;
            }
            $dataArray['lastName'] = $value_3;
        }
        if (array_key_exists('dateOfBirth', get_object_vars($data)) && null !== ($data->dateOfBirth ?? null)) {
            $dataArray['dateOfBirth'] = $data->dateOfBirth?->format('Y-m-d');
        }
        if (array_key_exists('countryOfBirth', get_object_vars($data)) && null !== ($data->countryOfBirth ?? null)) {
            $value_4 = $data->countryOfBirth;
            if (is_string($data->countryOfBirth)) {
                $value_4 = $data->countryOfBirth;
            } elseif (is_null($data->countryOfBirth)) {
                $value_4 = $data->countryOfBirth;
            }
            $dataArray['countryOfBirth'] = $value_4;
        }
        if (array_key_exists('nationality', get_object_vars($data)) && null !== ($data->nationality ?? null)) {
            $value_5 = $data->nationality;
            if (is_string($data->nationality)) {
                $value_5 = $data->nationality;
            } elseif (is_null($data->nationality)) {
                $value_5 = $data->nationality;
            }
            $dataArray['nationality'] = $value_5;
        }
        if (array_key_exists('section', get_object_vars($data)) && null !== ($data->section ?? null)) {
            $value_6 = $data->section;
            if (is_string($data->section)) {
                $value_6 = $data->section;
            } elseif (is_null($data->section)) {
                $value_6 = $data->section;
            }
            $dataArray['section'] = $value_6;
        }
        if (array_key_exists('position', get_object_vars($data)) && null !== ($data->position ?? null)) {
            $value_7 = $data->position;
            if (is_string($data->position)) {
                $value_7 = $data->position;
            } elseif (is_null($data->position)) {
                $value_7 = $data->position;
            }
            $dataArray['position'] = $value_7;
        }
        if (array_key_exists('shirtNumber', get_object_vars($data)) && null !== ($data->shirtNumber ?? null)) {
            $value_8 = $data->shirtNumber;
            if (is_int($data->shirtNumber)) {
                $value_8 = $data->shirtNumber;
            } elseif (is_null($data->shirtNumber)) {
                $value_8 = $data->shirtNumber;
            }
            $dataArray['shirtNumber'] = $value_8;
        }
        if (array_key_exists('contract', get_object_vars($data)) && null !== ($data->contract ?? null)) {
            $value_9 = $data->contract;
            if (is_object($data->contract)) {
                $normalized = $this->normalizer->normalize($data->contract, 'json', $context);
                $value_9 = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->contract)) {
                $value_9 = $data->contract;
            }
            $dataArray['contract'] = $value_9;
        }
        if (array_key_exists('currentTeam', get_object_vars($data)) && null !== ($data->currentTeam ?? null)) {
            $value_10 = $data->currentTeam;
            if (is_object($data->currentTeam)) {
                $normalized_1 = $this->normalizer->normalize($data->currentTeam, 'json', $context);
                $value_10 = \is_iterable($normalized_1) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_null($data->currentTeam)) {
                $value_10 = $data->currentTeam;
            }
            $dataArray['currentTeam'] = $value_10;
        }
        if (array_key_exists('lastUpdated', get_object_vars($data)) && null !== ($data->lastUpdated ?? null)) {
            $dataArray['lastUpdated'] = $data->lastUpdated?->format('Y-m-d\TH:i:sP');
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_11) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_11;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\Person::class => false];
    }
}