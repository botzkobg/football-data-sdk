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
class GetTeamMatchesFiltersNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\GetTeamMatchesFilters::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\GetTeamMatchesFilters::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\GetTeamMatchesFilters();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('competitions', $data) && $data['competitions'] !== null) {
            $value = $data['competitions'];
            if (is_string($data['competitions'])) {
                $value = $data['competitions'];
            } elseif (is_null($data['competitions'])) {
                $value = $data['competitions'];
            }
            $object->competitions = $value;
            unset($data['competitions']);
        }
        elseif (\array_key_exists('competitions', $data)) {
            $object->competitions = null;
            unset($data['competitions']);
        }
        if (\array_key_exists('permission', $data) && $data['permission'] !== null) {
            $value_1 = $data['permission'];
            if (is_string($data['permission'])) {
                $value_1 = $data['permission'];
            } elseif (is_null($data['permission'])) {
                $value_1 = $data['permission'];
            }
            $object->permission = $value_1;
            unset($data['permission']);
        }
        elseif (\array_key_exists('permission', $data)) {
            $object->permission = null;
            unset($data['permission']);
        }
        if (\array_key_exists('limit', $data) && $data['limit'] !== null) {
            $value_2 = $data['limit'];
            if (is_int($data['limit'])) {
                $value_2 = $data['limit'];
            } elseif (is_null($data['limit'])) {
                $value_2 = $data['limit'];
            }
            $object->limit = $value_2;
            unset($data['limit']);
        }
        elseif (\array_key_exists('limit', $data)) {
            $object->limit = null;
            unset($data['limit']);
        }
        if (\array_key_exists('dateFrom', $data) && $data['dateFrom'] !== null) {
            $value_3 = $data['dateFrom'];
            if (is_string($data['dateFrom'])) {
                $value_3 = $data['dateFrom'];
            } elseif (is_null($data['dateFrom'])) {
                $value_3 = $data['dateFrom'];
            }
            $object->dateFrom = $value_3;
            unset($data['dateFrom']);
        }
        elseif (\array_key_exists('dateFrom', $data)) {
            $object->dateFrom = null;
            unset($data['dateFrom']);
        }
        if (\array_key_exists('dateTo', $data) && $data['dateTo'] !== null) {
            $value_4 = $data['dateTo'];
            if (is_string($data['dateTo'])) {
                $value_4 = $data['dateTo'];
            } elseif (is_null($data['dateTo'])) {
                $value_4 = $data['dateTo'];
            }
            $object->dateTo = $value_4;
            unset($data['dateTo']);
        }
        elseif (\array_key_exists('dateTo', $data)) {
            $object->dateTo = null;
            unset($data['dateTo']);
        }
        if (\array_key_exists('season', $data) && $data['season'] !== null) {
            $value_5 = $data['season'];
            if (is_string($data['season'])) {
                $value_5 = $data['season'];
            } elseif (is_null($data['season'])) {
                $value_5 = $data['season'];
            }
            $object->season = $value_5;
            unset($data['season']);
        }
        elseif (\array_key_exists('season', $data)) {
            $object->season = null;
            unset($data['season']);
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $value_6 = $data['status'];
            if (is_string($data['status'])) {
                $value_6 = $data['status'];
            } elseif (is_null($data['status'])) {
                $value_6 = $data['status'];
            }
            $object->status = $value_6;
            unset($data['status']);
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
            unset($data['status']);
        }
        if (\array_key_exists('venue', $data) && $data['venue'] !== null) {
            $value_7 = $data['venue'];
            if (is_string($data['venue'])) {
                $value_7 = $data['venue'];
            } elseif (is_null($data['venue'])) {
                $value_7 = $data['venue'];
            }
            $object->venue = $value_7;
            unset($data['venue']);
        }
        elseif (\array_key_exists('venue', $data)) {
            $object->venue = null;
            unset($data['venue']);
        }
        foreach ($data as $key => $value_8) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_8;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('competitions', get_object_vars($data)) && null !== ($data->competitions ?? null)) {
            $value = $data->competitions;
            if (is_string($data->competitions)) {
                $value = $data->competitions;
            } elseif (is_null($data->competitions)) {
                $value = $data->competitions;
            }
            $dataArray['competitions'] = $value;
        }
        if (array_key_exists('permission', get_object_vars($data)) && null !== ($data->permission ?? null)) {
            $value_1 = $data->permission;
            if (is_string($data->permission)) {
                $value_1 = $data->permission;
            } elseif (is_null($data->permission)) {
                $value_1 = $data->permission;
            }
            $dataArray['permission'] = $value_1;
        }
        if (array_key_exists('limit', get_object_vars($data)) && null !== ($data->limit ?? null)) {
            $value_2 = $data->limit;
            if (is_int($data->limit)) {
                $value_2 = $data->limit;
            } elseif (is_null($data->limit)) {
                $value_2 = $data->limit;
            }
            $dataArray['limit'] = $value_2;
        }
        if (array_key_exists('dateFrom', get_object_vars($data)) && null !== ($data->dateFrom ?? null)) {
            $value_3 = $data->dateFrom;
            if (is_string($data->dateFrom)) {
                $value_3 = $data->dateFrom;
            } elseif (is_null($data->dateFrom)) {
                $value_3 = $data->dateFrom;
            }
            $dataArray['dateFrom'] = $value_3;
        }
        if (array_key_exists('dateTo', get_object_vars($data)) && null !== ($data->dateTo ?? null)) {
            $value_4 = $data->dateTo;
            if (is_string($data->dateTo)) {
                $value_4 = $data->dateTo;
            } elseif (is_null($data->dateTo)) {
                $value_4 = $data->dateTo;
            }
            $dataArray['dateTo'] = $value_4;
        }
        if (array_key_exists('season', get_object_vars($data)) && null !== ($data->season ?? null)) {
            $value_5 = $data->season;
            if (is_string($data->season)) {
                $value_5 = $data->season;
            } elseif (is_null($data->season)) {
                $value_5 = $data->season;
            }
            $dataArray['season'] = $value_5;
        }
        if (array_key_exists('status', get_object_vars($data)) && null !== ($data->status ?? null)) {
            $value_6 = $data->status;
            if (is_string($data->status)) {
                $value_6 = $data->status;
            } elseif (is_null($data->status)) {
                $value_6 = $data->status;
            }
            $dataArray['status'] = $value_6;
        }
        if (array_key_exists('venue', get_object_vars($data)) && null !== ($data->venue ?? null)) {
            $value_7 = $data->venue;
            if (is_string($data->venue)) {
                $value_7 = $data->venue;
            } elseif (is_null($data->venue)) {
                $value_7 = $data->venue;
            }
            $dataArray['venue'] = $value_7;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_8) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_8;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\GetTeamMatchesFilters::class => false];
    }
}