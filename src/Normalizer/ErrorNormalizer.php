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
class ErrorNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\Error::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\Error::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\Error();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('message', $data) && $data['message'] !== null) {
            $value = $data['message'];
            if (is_string($data['message'])) {
                $value = $data['message'];
            } elseif (is_null($data['message'])) {
                $value = $data['message'];
            }
            $object->message = $value;
            unset($data['message']);
        }
        elseif (\array_key_exists('message', $data)) {
            $object->message = null;
            unset($data['message']);
        }
        if (\array_key_exists('errorCode', $data) && $data['errorCode'] !== null) {
            $value_1 = $data['errorCode'];
            if (is_int($data['errorCode'])) {
                $value_1 = $data['errorCode'];
            } elseif (is_null($data['errorCode'])) {
                $value_1 = $data['errorCode'];
            }
            $object->errorCode = $value_1;
            unset($data['errorCode']);
        }
        elseif (\array_key_exists('errorCode', $data)) {
            $object->errorCode = null;
            unset($data['errorCode']);
        }
        if (\array_key_exists('error', $data) && $data['error'] !== null) {
            $value_2 = $data['error'];
            if (is_int($data['error'])) {
                $value_2 = $data['error'];
            } elseif (is_string($data['error'])) {
                $value_2 = $data['error'];
            } elseif (is_null($data['error'])) {
                $value_2 = $data['error'];
            }
            $object->error = $value_2;
            unset($data['error']);
        }
        elseif (\array_key_exists('error', $data)) {
            $object->error = null;
            unset($data['error']);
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
        if (array_key_exists('message', get_object_vars($data)) && null !== ($data->message ?? null)) {
            $value = $data->message;
            if (is_string($data->message)) {
                $value = $data->message;
            } elseif (is_null($data->message)) {
                $value = $data->message;
            }
            $dataArray['message'] = $value;
        }
        if (array_key_exists('errorCode', get_object_vars($data)) && null !== ($data->errorCode ?? null)) {
            $value_1 = $data->errorCode;
            if (is_int($data->errorCode)) {
                $value_1 = $data->errorCode;
            } elseif (is_null($data->errorCode)) {
                $value_1 = $data->errorCode;
            }
            $dataArray['errorCode'] = $value_1;
        }
        if (array_key_exists('error', get_object_vars($data)) && null !== ($data->error ?? null)) {
            $value_2 = $data->error;
            if (is_int($data->error)) {
                $value_2 = $data->error;
            } elseif (is_string($data->error)) {
                $value_2 = $data->error;
            } elseif (is_null($data->error)) {
                $value_2 = $data->error;
            }
            $dataArray['error'] = $value_2;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\Error::class => false];
    }
}