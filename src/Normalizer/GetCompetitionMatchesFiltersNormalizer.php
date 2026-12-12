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
class GetCompetitionMatchesFiltersNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesFilters::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesFilters::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesFilters();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('season', $data) && $data['season'] !== null) {
            $value = $data['season'];
            if (is_string($data['season'])) {
                $value = $data['season'];
            } elseif (is_null($data['season'])) {
                $value = $data['season'];
            }
            $object->season = $value;
            unset($data['season']);
        }
        elseif (\array_key_exists('season', $data)) {
            $object->season = null;
            unset($data['season']);
        }
        if (\array_key_exists('matchday', $data) && $data['matchday'] !== null) {
            $value_1 = $data['matchday'];
            if (is_string($data['matchday'])) {
                $value_1 = $data['matchday'];
            } elseif (is_null($data['matchday'])) {
                $value_1 = $data['matchday'];
            }
            $object->matchday = $value_1;
            unset($data['matchday']);
        }
        elseif (\array_key_exists('matchday', $data)) {
            $object->matchday = null;
            unset($data['matchday']);
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $value_2 = $data['status'];
            if (is_string($data['status'])) {
                $value_2 = $data['status'];
            } elseif (is_null($data['status'])) {
                $value_2 = $data['status'];
            }
            $object->status = $value_2;
            unset($data['status']);
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
            unset($data['status']);
        }
        if (\array_key_exists('stage', $data) && $data['stage'] !== null) {
            $value_3 = $data['stage'];
            if (is_string($data['stage'])) {
                $value_3 = $data['stage'];
            } elseif (is_null($data['stage'])) {
                $value_3 = $data['stage'];
            }
            $object->stage = $value_3;
            unset($data['stage']);
        }
        elseif (\array_key_exists('stage', $data)) {
            $object->stage = null;
            unset($data['stage']);
        }
        if (\array_key_exists('group', $data) && $data['group'] !== null) {
            $value_4 = $data['group'];
            if (is_string($data['group'])) {
                $value_4 = $data['group'];
            } elseif (is_null($data['group'])) {
                $value_4 = $data['group'];
            }
            $object->group = $value_4;
            unset($data['group']);
        }
        elseif (\array_key_exists('group', $data)) {
            $object->group = null;
            unset($data['group']);
        }
        if (\array_key_exists('dateFrom', $data) && $data['dateFrom'] !== null) {
            $value_5 = $data['dateFrom'];
            if (is_string($data['dateFrom'])) {
                $value_5 = $data['dateFrom'];
            } elseif (is_null($data['dateFrom'])) {
                $value_5 = $data['dateFrom'];
            }
            $object->dateFrom = $value_5;
            unset($data['dateFrom']);
        }
        elseif (\array_key_exists('dateFrom', $data)) {
            $object->dateFrom = null;
            unset($data['dateFrom']);
        }
        if (\array_key_exists('dateTo', $data) && $data['dateTo'] !== null) {
            $value_6 = $data['dateTo'];
            if (is_string($data['dateTo'])) {
                $value_6 = $data['dateTo'];
            } elseif (is_null($data['dateTo'])) {
                $value_6 = $data['dateTo'];
            }
            $object->dateTo = $value_6;
            unset($data['dateTo']);
        }
        elseif (\array_key_exists('dateTo', $data)) {
            $object->dateTo = null;
            unset($data['dateTo']);
        }
        foreach ($data as $key => $value_7) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_7;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('season', get_object_vars($data)) && null !== ($data->season ?? null)) {
            $value = $data->season;
            if (is_string($data->season)) {
                $value = $data->season;
            } elseif (is_null($data->season)) {
                $value = $data->season;
            }
            $dataArray['season'] = $value;
        }
        if (array_key_exists('matchday', get_object_vars($data)) && null !== ($data->matchday ?? null)) {
            $value_1 = $data->matchday;
            if (is_string($data->matchday)) {
                $value_1 = $data->matchday;
            } elseif (is_null($data->matchday)) {
                $value_1 = $data->matchday;
            }
            $dataArray['matchday'] = $value_1;
        }
        if (array_key_exists('status', get_object_vars($data)) && null !== ($data->status ?? null)) {
            $value_2 = $data->status;
            if (is_string($data->status)) {
                $value_2 = $data->status;
            } elseif (is_null($data->status)) {
                $value_2 = $data->status;
            }
            $dataArray['status'] = $value_2;
        }
        if (array_key_exists('stage', get_object_vars($data)) && null !== ($data->stage ?? null)) {
            $value_3 = $data->stage;
            if (is_string($data->stage)) {
                $value_3 = $data->stage;
            } elseif (is_null($data->stage)) {
                $value_3 = $data->stage;
            }
            $dataArray['stage'] = $value_3;
        }
        if (array_key_exists('group', get_object_vars($data)) && null !== ($data->group ?? null)) {
            $value_4 = $data->group;
            if (is_string($data->group)) {
                $value_4 = $data->group;
            } elseif (is_null($data->group)) {
                $value_4 = $data->group;
            }
            $dataArray['group'] = $value_4;
        }
        if (array_key_exists('dateFrom', get_object_vars($data)) && null !== ($data->dateFrom ?? null)) {
            $value_5 = $data->dateFrom;
            if (is_string($data->dateFrom)) {
                $value_5 = $data->dateFrom;
            } elseif (is_null($data->dateFrom)) {
                $value_5 = $data->dateFrom;
            }
            $dataArray['dateFrom'] = $value_5;
        }
        if (array_key_exists('dateTo', get_object_vars($data)) && null !== ($data->dateTo ?? null)) {
            $value_6 = $data->dateTo;
            if (is_string($data->dateTo)) {
                $value_6 = $data->dateTo;
            } elseif (is_null($data->dateTo)) {
                $value_6 = $data->dateTo;
            }
            $dataArray['dateTo'] = $value_6;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_7) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_7;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\GetCompetitionMatchesFilters::class => false];
    }
}