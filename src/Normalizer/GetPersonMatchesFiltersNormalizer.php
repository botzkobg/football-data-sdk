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
class GetPersonMatchesFiltersNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\GetPersonMatchesFilters::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\GetPersonMatchesFilters::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\GetPersonMatchesFilters();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('limit', $data) && $data['limit'] !== null) {
            $value = $data['limit'];
            if (is_int($data['limit'])) {
                $value = $data['limit'];
            } elseif (is_null($data['limit'])) {
                $value = $data['limit'];
            }
            $object->limit = $value;
            unset($data['limit']);
        }
        elseif (\array_key_exists('limit', $data)) {
            $object->limit = null;
            unset($data['limit']);
        }
        if (\array_key_exists('offset', $data) && $data['offset'] !== null) {
            $value_1 = $data['offset'];
            if (is_int($data['offset'])) {
                $value_1 = $data['offset'];
            } elseif (is_null($data['offset'])) {
                $value_1 = $data['offset'];
            }
            $object->offset = $value_1;
            unset($data['offset']);
        }
        elseif (\array_key_exists('offset', $data)) {
            $object->offset = null;
            unset($data['offset']);
        }
        if (\array_key_exists('competitions', $data) && $data['competitions'] !== null) {
            $value_2 = $data['competitions'];
            if (is_string($data['competitions'])) {
                $value_2 = $data['competitions'];
            } elseif (is_null($data['competitions'])) {
                $value_2 = $data['competitions'];
            }
            $object->competitions = $value_2;
            unset($data['competitions']);
        }
        elseif (\array_key_exists('competitions', $data)) {
            $object->competitions = null;
            unset($data['competitions']);
        }
        if (\array_key_exists('permission', $data) && $data['permission'] !== null) {
            $value_3 = $data['permission'];
            if (is_string($data['permission'])) {
                $value_3 = $data['permission'];
            } elseif (is_null($data['permission'])) {
                $value_3 = $data['permission'];
            }
            $object->permission = $value_3;
            unset($data['permission']);
        }
        elseif (\array_key_exists('permission', $data)) {
            $object->permission = null;
            unset($data['permission']);
        }
        if (\array_key_exists('lineup', $data) && $data['lineup'] !== null) {
            $value_4 = $data['lineup'];
            if (is_string($data['lineup'])) {
                $value_4 = $data['lineup'];
            } elseif (is_null($data['lineup'])) {
                $value_4 = $data['lineup'];
            }
            $object->lineup = $value_4;
            unset($data['lineup']);
        }
        elseif (\array_key_exists('lineup', $data)) {
            $object->lineup = null;
            unset($data['lineup']);
        }
        if (\array_key_exists('e', $data) && $data['e'] !== null) {
            $value_5 = $data['e'];
            if (is_string($data['e'])) {
                $value_5 = $data['e'];
            } elseif (is_null($data['e'])) {
                $value_5 = $data['e'];
            }
            $object->e = $value_5;
            unset($data['e']);
        }
        elseif (\array_key_exists('e', $data)) {
            $object->e = null;
            unset($data['e']);
        }
        if (\array_key_exists('dateFrom', $data) && $data['dateFrom'] !== null) {
            $value_6 = $data['dateFrom'];
            if (is_string($data['dateFrom'])) {
                $value_6 = $data['dateFrom'];
            } elseif (is_null($data['dateFrom'])) {
                $value_6 = $data['dateFrom'];
            }
            $object->dateFrom = $value_6;
            unset($data['dateFrom']);
        }
        elseif (\array_key_exists('dateFrom', $data)) {
            $object->dateFrom = null;
            unset($data['dateFrom']);
        }
        if (\array_key_exists('dateTo', $data) && $data['dateTo'] !== null) {
            $value_7 = $data['dateTo'];
            if (is_string($data['dateTo'])) {
                $value_7 = $data['dateTo'];
            } elseif (is_null($data['dateTo'])) {
                $value_7 = $data['dateTo'];
            }
            $object->dateTo = $value_7;
            unset($data['dateTo']);
        }
        elseif (\array_key_exists('dateTo', $data)) {
            $object->dateTo = null;
            unset($data['dateTo']);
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
        if (array_key_exists('limit', get_object_vars($data)) && null !== ($data->limit ?? null)) {
            $value = $data->limit;
            if (is_int($data->limit)) {
                $value = $data->limit;
            } elseif (is_null($data->limit)) {
                $value = $data->limit;
            }
            $dataArray['limit'] = $value;
        }
        if (array_key_exists('offset', get_object_vars($data)) && null !== ($data->offset ?? null)) {
            $value_1 = $data->offset;
            if (is_int($data->offset)) {
                $value_1 = $data->offset;
            } elseif (is_null($data->offset)) {
                $value_1 = $data->offset;
            }
            $dataArray['offset'] = $value_1;
        }
        if (array_key_exists('competitions', get_object_vars($data)) && null !== ($data->competitions ?? null)) {
            $value_2 = $data->competitions;
            if (is_string($data->competitions)) {
                $value_2 = $data->competitions;
            } elseif (is_null($data->competitions)) {
                $value_2 = $data->competitions;
            }
            $dataArray['competitions'] = $value_2;
        }
        if (array_key_exists('permission', get_object_vars($data)) && null !== ($data->permission ?? null)) {
            $value_3 = $data->permission;
            if (is_string($data->permission)) {
                $value_3 = $data->permission;
            } elseif (is_null($data->permission)) {
                $value_3 = $data->permission;
            }
            $dataArray['permission'] = $value_3;
        }
        if (array_key_exists('lineup', get_object_vars($data)) && null !== ($data->lineup ?? null)) {
            $value_4 = $data->lineup;
            if (is_string($data->lineup)) {
                $value_4 = $data->lineup;
            } elseif (is_null($data->lineup)) {
                $value_4 = $data->lineup;
            }
            $dataArray['lineup'] = $value_4;
        }
        if (array_key_exists('e', get_object_vars($data)) && null !== ($data->e ?? null)) {
            $value_5 = $data->e;
            if (is_string($data->e)) {
                $value_5 = $data->e;
            } elseif (is_null($data->e)) {
                $value_5 = $data->e;
            }
            $dataArray['e'] = $value_5;
        }
        if (array_key_exists('dateFrom', get_object_vars($data)) && null !== ($data->dateFrom ?? null)) {
            $value_6 = $data->dateFrom;
            if (is_string($data->dateFrom)) {
                $value_6 = $data->dateFrom;
            } elseif (is_null($data->dateFrom)) {
                $value_6 = $data->dateFrom;
            }
            $dataArray['dateFrom'] = $value_6;
        }
        if (array_key_exists('dateTo', get_object_vars($data)) && null !== ($data->dateTo ?? null)) {
            $value_7 = $data->dateTo;
            if (is_string($data->dateTo)) {
                $value_7 = $data->dateTo;
            } elseif (is_null($data->dateTo)) {
                $value_7 = $data->dateTo;
            }
            $dataArray['dateTo'] = $value_7;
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
        return [\ScoreWiz\FootballDataSdk\Model\GetPersonMatchesFilters::class => false];
    }
}