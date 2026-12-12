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
class OddsAvailableNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\OddsAvailable::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\OddsAvailable::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\OddsAvailable();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('homeWin', $data) && $data['homeWin'] !== null) {
            $value = $data['homeWin'];
            if (is_float($data['homeWin'])) {
                $value = $data['homeWin'];
            } elseif (is_null($data['homeWin'])) {
                $value = $data['homeWin'];
            }
            $object->homeWin = $value;
            unset($data['homeWin']);
        }
        elseif (\array_key_exists('homeWin', $data)) {
            $object->homeWin = null;
            unset($data['homeWin']);
        }
        if (\array_key_exists('draw', $data) && $data['draw'] !== null) {
            $value_1 = $data['draw'];
            if (is_float($data['draw'])) {
                $value_1 = $data['draw'];
            } elseif (is_null($data['draw'])) {
                $value_1 = $data['draw'];
            }
            $object->draw = $value_1;
            unset($data['draw']);
        }
        elseif (\array_key_exists('draw', $data)) {
            $object->draw = null;
            unset($data['draw']);
        }
        if (\array_key_exists('awayWin', $data) && $data['awayWin'] !== null) {
            $value_2 = $data['awayWin'];
            if (is_float($data['awayWin'])) {
                $value_2 = $data['awayWin'];
            } elseif (is_null($data['awayWin'])) {
                $value_2 = $data['awayWin'];
            }
            $object->awayWin = $value_2;
            unset($data['awayWin']);
        }
        elseif (\array_key_exists('awayWin', $data)) {
            $object->awayWin = null;
            unset($data['awayWin']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $value = $data->homeWin;
        if (is_float($data->homeWin)) {
            $value = $data->homeWin;
        } elseif (is_null($data->homeWin)) {
            $value = $data->homeWin;
        }
        $dataArray['homeWin'] = $value;
        $value_1 = $data->draw;
        if (is_float($data->draw)) {
            $value_1 = $data->draw;
        } elseif (is_null($data->draw)) {
            $value_1 = $data->draw;
        }
        $dataArray['draw'] = $value_1;
        $value_2 = $data->awayWin;
        if (is_float($data->awayWin)) {
            $value_2 = $data->awayWin;
        } elseif (is_null($data->awayWin)) {
            $value_2 = $data->awayWin;
        }
        $dataArray['awayWin'] = $value_2;
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\OddsAvailable::class => false];
    }
}