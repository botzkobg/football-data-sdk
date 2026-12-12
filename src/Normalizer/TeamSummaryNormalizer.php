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
class TeamSummaryNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\TeamSummary::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\TeamSummary::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\TeamSummary();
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
        if (\array_key_exists('shortName', $data) && $data['shortName'] !== null) {
            $value_2 = $data['shortName'];
            if (is_string($data['shortName'])) {
                $value_2 = $data['shortName'];
            } elseif (is_null($data['shortName'])) {
                $value_2 = $data['shortName'];
            }
            $object->shortName = $value_2;
            unset($data['shortName']);
        }
        elseif (\array_key_exists('shortName', $data)) {
            $object->shortName = null;
            unset($data['shortName']);
        }
        if (\array_key_exists('tla', $data) && $data['tla'] !== null) {
            $value_3 = $data['tla'];
            if (is_string($data['tla'])) {
                $value_3 = $data['tla'];
            } elseif (is_null($data['tla'])) {
                $value_3 = $data['tla'];
            }
            $object->tla = $value_3;
            unset($data['tla']);
        }
        elseif (\array_key_exists('tla', $data)) {
            $object->tla = null;
            unset($data['tla']);
        }
        if (\array_key_exists('crest', $data) && $data['crest'] !== null) {
            $value_4 = $data['crest'];
            if (is_string($data['crest'])) {
                $value_4 = $data['crest'];
            } elseif (is_null($data['crest'])) {
                $value_4 = $data['crest'];
            }
            $object->crest = $value_4;
            unset($data['crest']);
        }
        elseif (\array_key_exists('crest', $data)) {
            $object->crest = null;
            unset($data['crest']);
        }
        foreach ($data as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_5;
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
        if (array_key_exists('shortName', get_object_vars($data)) && null !== ($data->shortName ?? null)) {
            $value_2 = $data->shortName;
            if (is_string($data->shortName)) {
                $value_2 = $data->shortName;
            } elseif (is_null($data->shortName)) {
                $value_2 = $data->shortName;
            }
            $dataArray['shortName'] = $value_2;
        }
        if (array_key_exists('tla', get_object_vars($data)) && null !== ($data->tla ?? null)) {
            $value_3 = $data->tla;
            if (is_string($data->tla)) {
                $value_3 = $data->tla;
            } elseif (is_null($data->tla)) {
                $value_3 = $data->tla;
            }
            $dataArray['tla'] = $value_3;
        }
        if (array_key_exists('crest', get_object_vars($data)) && null !== ($data->crest ?? null)) {
            $value_4 = $data->crest;
            if (is_string($data->crest)) {
                $value_4 = $data->crest;
            } elseif (is_null($data->crest)) {
                $value_4 = $data->crest;
            }
            $dataArray['crest'] = $value_4;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_5;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\TeamSummary::class => false];
    }
}