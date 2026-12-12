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
class ScoreLineNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\ScoreLine::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\ScoreLine::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\ScoreLine();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('home', $data) && $data['home'] !== null) {
            $value = $data['home'];
            if (is_int($data['home'])) {
                $value = $data['home'];
            } elseif (is_null($data['home'])) {
                $value = $data['home'];
            }
            $object->home = $value;
            unset($data['home']);
        }
        elseif (\array_key_exists('home', $data)) {
            $object->home = null;
            unset($data['home']);
        }
        if (\array_key_exists('away', $data) && $data['away'] !== null) {
            $value_1 = $data['away'];
            if (is_int($data['away'])) {
                $value_1 = $data['away'];
            } elseif (is_null($data['away'])) {
                $value_1 = $data['away'];
            }
            $object->away = $value_1;
            unset($data['away']);
        }
        elseif (\array_key_exists('away', $data)) {
            $object->away = null;
            unset($data['away']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('home', get_object_vars($data)) && null !== ($data->home ?? null)) {
            $value = $data->home;
            if (is_int($data->home)) {
                $value = $data->home;
            } elseif (is_null($data->home)) {
                $value = $data->home;
            }
            $dataArray['home'] = $value;
        }
        if (array_key_exists('away', get_object_vars($data)) && null !== ($data->away ?? null)) {
            $value_1 = $data->away;
            if (is_int($data->away)) {
                $value_1 = $data->away;
            } elseif (is_null($data->away)) {
                $value_1 = $data->away;
            }
            $dataArray['away'] = $value_1;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\ScoreLine::class => false];
    }
}