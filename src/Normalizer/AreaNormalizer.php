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
class AreaNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\Area::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\Area::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\Area();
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
        if (\array_key_exists('code', $data) && $data['code'] !== null) {
            $value_2 = $data['code'];
            if (is_string($data['code'])) {
                $value_2 = $data['code'];
            } elseif (is_null($data['code'])) {
                $value_2 = $data['code'];
            }
            $object->code = $value_2;
            unset($data['code']);
        }
        elseif (\array_key_exists('code', $data)) {
            $object->code = null;
            unset($data['code']);
        }
        if (\array_key_exists('countryCode', $data) && $data['countryCode'] !== null) {
            $value_3 = $data['countryCode'];
            if (is_string($data['countryCode'])) {
                $value_3 = $data['countryCode'];
            } elseif (is_null($data['countryCode'])) {
                $value_3 = $data['countryCode'];
            }
            $object->countryCode = $value_3;
            unset($data['countryCode']);
        }
        elseif (\array_key_exists('countryCode', $data)) {
            $object->countryCode = null;
            unset($data['countryCode']);
        }
        if (\array_key_exists('flag', $data) && $data['flag'] !== null) {
            $value_4 = $data['flag'];
            if (is_string($data['flag'])) {
                $value_4 = $data['flag'];
            } elseif (is_null($data['flag'])) {
                $value_4 = $data['flag'];
            }
            $object->flag = $value_4;
            unset($data['flag']);
        }
        elseif (\array_key_exists('flag', $data)) {
            $object->flag = null;
            unset($data['flag']);
        }
        if (\array_key_exists('parentAreaId', $data) && $data['parentAreaId'] !== null) {
            $value_5 = $data['parentAreaId'];
            if (is_int($data['parentAreaId'])) {
                $value_5 = $data['parentAreaId'];
            } elseif (is_null($data['parentAreaId'])) {
                $value_5 = $data['parentAreaId'];
            }
            $object->parentAreaId = $value_5;
            unset($data['parentAreaId']);
        }
        elseif (\array_key_exists('parentAreaId', $data)) {
            $object->parentAreaId = null;
            unset($data['parentAreaId']);
        }
        if (\array_key_exists('parentArea', $data) && $data['parentArea'] !== null) {
            $value_6 = $data['parentArea'];
            if (is_string($data['parentArea'])) {
                $value_6 = $data['parentArea'];
            } elseif (is_null($data['parentArea'])) {
                $value_6 = $data['parentArea'];
            }
            $object->parentArea = $value_6;
            unset($data['parentArea']);
        }
        elseif (\array_key_exists('parentArea', $data)) {
            $object->parentArea = null;
            unset($data['parentArea']);
        }
        if (\array_key_exists('childAreas', $data) && $data['childAreas'] !== null) {
            $values = [];
            foreach ($data['childAreas'] as $value_7) {
                $values[] = $this->denormalizer->denormalize($value_7, \ScoreWiz\FootballDataSdk\Model\Area::class, 'json', $context);
            }
            $object->childAreas = $values;
            unset($data['childAreas']);
        }
        elseif (\array_key_exists('childAreas', $data)) {
            $object->childAreas = null;
            unset($data['childAreas']);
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
        if (array_key_exists('code', get_object_vars($data)) && null !== ($data->code ?? null)) {
            $value_2 = $data->code;
            if (is_string($data->code)) {
                $value_2 = $data->code;
            } elseif (is_null($data->code)) {
                $value_2 = $data->code;
            }
            $dataArray['code'] = $value_2;
        }
        if (array_key_exists('countryCode', get_object_vars($data)) && null !== ($data->countryCode ?? null)) {
            $value_3 = $data->countryCode;
            if (is_string($data->countryCode)) {
                $value_3 = $data->countryCode;
            } elseif (is_null($data->countryCode)) {
                $value_3 = $data->countryCode;
            }
            $dataArray['countryCode'] = $value_3;
        }
        if (array_key_exists('flag', get_object_vars($data)) && null !== ($data->flag ?? null)) {
            $value_4 = $data->flag;
            if (is_string($data->flag)) {
                $value_4 = $data->flag;
            } elseif (is_null($data->flag)) {
                $value_4 = $data->flag;
            }
            $dataArray['flag'] = $value_4;
        }
        if (array_key_exists('parentAreaId', get_object_vars($data)) && null !== ($data->parentAreaId ?? null)) {
            $value_5 = $data->parentAreaId;
            if (is_int($data->parentAreaId)) {
                $value_5 = $data->parentAreaId;
            } elseif (is_null($data->parentAreaId)) {
                $value_5 = $data->parentAreaId;
            }
            $dataArray['parentAreaId'] = $value_5;
        }
        if (array_key_exists('parentArea', get_object_vars($data)) && null !== ($data->parentArea ?? null)) {
            $value_6 = $data->parentArea;
            if (is_string($data->parentArea)) {
                $value_6 = $data->parentArea;
            } elseif (is_null($data->parentArea)) {
                $value_6 = $data->parentArea;
            }
            $dataArray['parentArea'] = $value_6;
        }
        if (array_key_exists('childAreas', get_object_vars($data)) && null !== ($data->childAreas ?? null)) {
            $values = [];
            foreach ($data->childAreas as $value_7) {
                $normalized = $value_7 === null ? null : $this->normalizer->normalize($value_7, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \ScoreWiz\FootballDataSdk\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['childAreas'] = $values;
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
        return [\ScoreWiz\FootballDataSdk\Model\Area::class => false];
    }
}