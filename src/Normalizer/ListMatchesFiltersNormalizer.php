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
class ListMatchesFiltersNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\ListMatchesFilters::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\ListMatchesFilters::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\ListMatchesFilters();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('dateFrom', $data) && $data['dateFrom'] !== null) {
            $value = $data['dateFrom'];
            if (is_string($data['dateFrom'])) {
                $value = $data['dateFrom'];
            } elseif (is_null($data['dateFrom'])) {
                $value = $data['dateFrom'];
            }
            $object->dateFrom = $value;
            unset($data['dateFrom']);
        }
        elseif (\array_key_exists('dateFrom', $data)) {
            $object->dateFrom = null;
            unset($data['dateFrom']);
        }
        if (\array_key_exists('dateTo', $data) && $data['dateTo'] !== null) {
            $value_1 = $data['dateTo'];
            if (is_string($data['dateTo'])) {
                $value_1 = $data['dateTo'];
            } elseif (is_null($data['dateTo'])) {
                $value_1 = $data['dateTo'];
            }
            $object->dateTo = $value_1;
            unset($data['dateTo']);
        }
        elseif (\array_key_exists('dateTo', $data)) {
            $object->dateTo = null;
            unset($data['dateTo']);
        }
        if (\array_key_exists('permission', $data) && $data['permission'] !== null) {
            $value_2 = $data['permission'];
            if (is_string($data['permission'])) {
                $value_2 = $data['permission'];
            } elseif (is_null($data['permission'])) {
                $value_2 = $data['permission'];
            }
            $object->permission = $value_2;
            unset($data['permission']);
        }
        elseif (\array_key_exists('permission', $data)) {
            $object->permission = null;
            unset($data['permission']);
        }
        if (\array_key_exists('status', $data) && $data['status'] !== null) {
            $value_3 = $data['status'];
            if (is_string($data['status'])) {
                $value_3 = $data['status'];
            } elseif (is_null($data['status'])) {
                $value_3 = $data['status'];
            }
            $object->status = $value_3;
            unset($data['status']);
        }
        elseif (\array_key_exists('status', $data)) {
            $object->status = null;
            unset($data['status']);
        }
        if (\array_key_exists('ids', $data) && $data['ids'] !== null) {
            $value_4 = $data['ids'];
            if (is_string($data['ids'])) {
                $value_4 = $data['ids'];
            } elseif (is_null($data['ids'])) {
                $value_4 = $data['ids'];
            }
            $object->ids = $value_4;
            unset($data['ids']);
        }
        elseif (\array_key_exists('ids', $data)) {
            $object->ids = null;
            unset($data['ids']);
        }
        if (\array_key_exists('date', $data) && $data['date'] !== null) {
            $value_5 = $data['date'];
            if (is_string($data['date'])) {
                $value_5 = $data['date'];
            } elseif (is_null($data['date'])) {
                $value_5 = $data['date'];
            }
            $object->date = $value_5;
            unset($data['date']);
        }
        elseif (\array_key_exists('date', $data)) {
            $object->date = null;
            unset($data['date']);
        }
        if (\array_key_exists('competitions', $data) && $data['competitions'] !== null) {
            $value_6 = $data['competitions'];
            if (is_string($data['competitions'])) {
                $value_6 = $data['competitions'];
            } elseif (is_null($data['competitions'])) {
                $value_6 = $data['competitions'];
            }
            $object->competitions = $value_6;
            unset($data['competitions']);
        }
        elseif (\array_key_exists('competitions', $data)) {
            $object->competitions = null;
            unset($data['competitions']);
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
        if (array_key_exists('dateFrom', get_object_vars($data)) && null !== ($data->dateFrom ?? null)) {
            $value = $data->dateFrom;
            if (is_string($data->dateFrom)) {
                $value = $data->dateFrom;
            } elseif (is_null($data->dateFrom)) {
                $value = $data->dateFrom;
            }
            $dataArray['dateFrom'] = $value;
        }
        if (array_key_exists('dateTo', get_object_vars($data)) && null !== ($data->dateTo ?? null)) {
            $value_1 = $data->dateTo;
            if (is_string($data->dateTo)) {
                $value_1 = $data->dateTo;
            } elseif (is_null($data->dateTo)) {
                $value_1 = $data->dateTo;
            }
            $dataArray['dateTo'] = $value_1;
        }
        if (array_key_exists('permission', get_object_vars($data)) && null !== ($data->permission ?? null)) {
            $value_2 = $data->permission;
            if (is_string($data->permission)) {
                $value_2 = $data->permission;
            } elseif (is_null($data->permission)) {
                $value_2 = $data->permission;
            }
            $dataArray['permission'] = $value_2;
        }
        if (array_key_exists('status', get_object_vars($data)) && null !== ($data->status ?? null)) {
            $value_3 = $data->status;
            if (is_string($data->status)) {
                $value_3 = $data->status;
            } elseif (is_null($data->status)) {
                $value_3 = $data->status;
            }
            $dataArray['status'] = $value_3;
        }
        if (array_key_exists('ids', get_object_vars($data)) && null !== ($data->ids ?? null)) {
            $value_4 = $data->ids;
            if (is_string($data->ids)) {
                $value_4 = $data->ids;
            } elseif (is_null($data->ids)) {
                $value_4 = $data->ids;
            }
            $dataArray['ids'] = $value_4;
        }
        if (array_key_exists('date', get_object_vars($data)) && null !== ($data->date ?? null)) {
            $value_5 = $data->date;
            if (is_string($data->date)) {
                $value_5 = $data->date;
            } elseif (is_null($data->date)) {
                $value_5 = $data->date;
            }
            $dataArray['date'] = $value_5;
        }
        if (array_key_exists('competitions', get_object_vars($data)) && null !== ($data->competitions ?? null)) {
            $value_6 = $data->competitions;
            if (is_string($data->competitions)) {
                $value_6 = $data->competitions;
            } elseif (is_null($data->competitions)) {
                $value_6 = $data->competitions;
            }
            $dataArray['competitions'] = $value_6;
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
        return [\ScoreWiz\FootballDataSdk\Model\ListMatchesFilters::class => false];
    }
}