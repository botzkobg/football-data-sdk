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
class PersonMatchAggregationsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\PersonMatchAggregations::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\PersonMatchAggregations::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\PersonMatchAggregations();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('matchesOnPitch', $data) && $data['matchesOnPitch'] !== null) {
            $value = $data['matchesOnPitch'];
            if (is_int($data['matchesOnPitch'])) {
                $value = $data['matchesOnPitch'];
            } elseif (is_null($data['matchesOnPitch'])) {
                $value = $data['matchesOnPitch'];
            }
            $object->matchesOnPitch = $value;
            unset($data['matchesOnPitch']);
        }
        elseif (\array_key_exists('matchesOnPitch', $data)) {
            $object->matchesOnPitch = null;
            unset($data['matchesOnPitch']);
        }
        if (\array_key_exists('startingXI', $data) && $data['startingXI'] !== null) {
            $value_1 = $data['startingXI'];
            if (is_int($data['startingXI'])) {
                $value_1 = $data['startingXI'];
            } elseif (is_null($data['startingXI'])) {
                $value_1 = $data['startingXI'];
            }
            $object->startingXI = $value_1;
            unset($data['startingXI']);
        }
        elseif (\array_key_exists('startingXI', $data)) {
            $object->startingXI = null;
            unset($data['startingXI']);
        }
        if (\array_key_exists('minutesPlayed', $data) && $data['minutesPlayed'] !== null) {
            $value_2 = $data['minutesPlayed'];
            if (is_int($data['minutesPlayed'])) {
                $value_2 = $data['minutesPlayed'];
            } elseif (is_null($data['minutesPlayed'])) {
                $value_2 = $data['minutesPlayed'];
            }
            $object->minutesPlayed = $value_2;
            unset($data['minutesPlayed']);
        }
        elseif (\array_key_exists('minutesPlayed', $data)) {
            $object->minutesPlayed = null;
            unset($data['minutesPlayed']);
        }
        if (\array_key_exists('goals', $data) && $data['goals'] !== null) {
            $value_3 = $data['goals'];
            if (is_int($data['goals'])) {
                $value_3 = $data['goals'];
            } elseif (is_null($data['goals'])) {
                $value_3 = $data['goals'];
            }
            $object->goals = $value_3;
            unset($data['goals']);
        }
        elseif (\array_key_exists('goals', $data)) {
            $object->goals = null;
            unset($data['goals']);
        }
        if (\array_key_exists('ownGoals', $data) && $data['ownGoals'] !== null) {
            $value_4 = $data['ownGoals'];
            if (is_int($data['ownGoals'])) {
                $value_4 = $data['ownGoals'];
            } elseif (is_null($data['ownGoals'])) {
                $value_4 = $data['ownGoals'];
            }
            $object->ownGoals = $value_4;
            unset($data['ownGoals']);
        }
        elseif (\array_key_exists('ownGoals', $data)) {
            $object->ownGoals = null;
            unset($data['ownGoals']);
        }
        if (\array_key_exists('assists', $data) && $data['assists'] !== null) {
            $value_5 = $data['assists'];
            if (is_int($data['assists'])) {
                $value_5 = $data['assists'];
            } elseif (is_null($data['assists'])) {
                $value_5 = $data['assists'];
            }
            $object->assists = $value_5;
            unset($data['assists']);
        }
        elseif (\array_key_exists('assists', $data)) {
            $object->assists = null;
            unset($data['assists']);
        }
        if (\array_key_exists('penalties', $data) && $data['penalties'] !== null) {
            $value_6 = $data['penalties'];
            if (is_int($data['penalties'])) {
                $value_6 = $data['penalties'];
            } elseif (is_null($data['penalties'])) {
                $value_6 = $data['penalties'];
            }
            $object->penalties = $value_6;
            unset($data['penalties']);
        }
        elseif (\array_key_exists('penalties', $data)) {
            $object->penalties = null;
            unset($data['penalties']);
        }
        if (\array_key_exists('subbedOut', $data) && $data['subbedOut'] !== null) {
            $value_7 = $data['subbedOut'];
            if (is_int($data['subbedOut'])) {
                $value_7 = $data['subbedOut'];
            } elseif (is_null($data['subbedOut'])) {
                $value_7 = $data['subbedOut'];
            }
            $object->subbedOut = $value_7;
            unset($data['subbedOut']);
        }
        elseif (\array_key_exists('subbedOut', $data)) {
            $object->subbedOut = null;
            unset($data['subbedOut']);
        }
        if (\array_key_exists('subbedIn', $data) && $data['subbedIn'] !== null) {
            $value_8 = $data['subbedIn'];
            if (is_int($data['subbedIn'])) {
                $value_8 = $data['subbedIn'];
            } elseif (is_null($data['subbedIn'])) {
                $value_8 = $data['subbedIn'];
            }
            $object->subbedIn = $value_8;
            unset($data['subbedIn']);
        }
        elseif (\array_key_exists('subbedIn', $data)) {
            $object->subbedIn = null;
            unset($data['subbedIn']);
        }
        if (\array_key_exists('yellowCards', $data) && $data['yellowCards'] !== null) {
            $value_9 = $data['yellowCards'];
            if (is_int($data['yellowCards'])) {
                $value_9 = $data['yellowCards'];
            } elseif (is_null($data['yellowCards'])) {
                $value_9 = $data['yellowCards'];
            }
            $object->yellowCards = $value_9;
            unset($data['yellowCards']);
        }
        elseif (\array_key_exists('yellowCards', $data)) {
            $object->yellowCards = null;
            unset($data['yellowCards']);
        }
        if (\array_key_exists('yellowRedCards', $data) && $data['yellowRedCards'] !== null) {
            $value_10 = $data['yellowRedCards'];
            if (is_int($data['yellowRedCards'])) {
                $value_10 = $data['yellowRedCards'];
            } elseif (is_null($data['yellowRedCards'])) {
                $value_10 = $data['yellowRedCards'];
            }
            $object->yellowRedCards = $value_10;
            unset($data['yellowRedCards']);
        }
        elseif (\array_key_exists('yellowRedCards', $data)) {
            $object->yellowRedCards = null;
            unset($data['yellowRedCards']);
        }
        if (\array_key_exists('redCards', $data) && $data['redCards'] !== null) {
            $value_11 = $data['redCards'];
            if (is_int($data['redCards'])) {
                $value_11 = $data['redCards'];
            } elseif (is_null($data['redCards'])) {
                $value_11 = $data['redCards'];
            }
            $object->redCards = $value_11;
            unset($data['redCards']);
        }
        elseif (\array_key_exists('redCards', $data)) {
            $object->redCards = null;
            unset($data['redCards']);
        }
        foreach ($data as $key => $value_12) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_12;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $value = $data->matchesOnPitch;
        if (is_int($data->matchesOnPitch)) {
            $value = $data->matchesOnPitch;
        } elseif (is_null($data->matchesOnPitch)) {
            $value = $data->matchesOnPitch;
        }
        $dataArray['matchesOnPitch'] = $value;
        $value_1 = $data->startingXI;
        if (is_int($data->startingXI)) {
            $value_1 = $data->startingXI;
        } elseif (is_null($data->startingXI)) {
            $value_1 = $data->startingXI;
        }
        $dataArray['startingXI'] = $value_1;
        $value_2 = $data->minutesPlayed;
        if (is_int($data->minutesPlayed)) {
            $value_2 = $data->minutesPlayed;
        } elseif (is_null($data->minutesPlayed)) {
            $value_2 = $data->minutesPlayed;
        }
        $dataArray['minutesPlayed'] = $value_2;
        $value_3 = $data->goals;
        if (is_int($data->goals)) {
            $value_3 = $data->goals;
        } elseif (is_null($data->goals)) {
            $value_3 = $data->goals;
        }
        $dataArray['goals'] = $value_3;
        $value_4 = $data->ownGoals;
        if (is_int($data->ownGoals)) {
            $value_4 = $data->ownGoals;
        } elseif (is_null($data->ownGoals)) {
            $value_4 = $data->ownGoals;
        }
        $dataArray['ownGoals'] = $value_4;
        $value_5 = $data->assists;
        if (is_int($data->assists)) {
            $value_5 = $data->assists;
        } elseif (is_null($data->assists)) {
            $value_5 = $data->assists;
        }
        $dataArray['assists'] = $value_5;
        $value_6 = $data->penalties;
        if (is_int($data->penalties)) {
            $value_6 = $data->penalties;
        } elseif (is_null($data->penalties)) {
            $value_6 = $data->penalties;
        }
        $dataArray['penalties'] = $value_6;
        $value_7 = $data->subbedOut;
        if (is_int($data->subbedOut)) {
            $value_7 = $data->subbedOut;
        } elseif (is_null($data->subbedOut)) {
            $value_7 = $data->subbedOut;
        }
        $dataArray['subbedOut'] = $value_7;
        $value_8 = $data->subbedIn;
        if (is_int($data->subbedIn)) {
            $value_8 = $data->subbedIn;
        } elseif (is_null($data->subbedIn)) {
            $value_8 = $data->subbedIn;
        }
        $dataArray['subbedIn'] = $value_8;
        $value_9 = $data->yellowCards;
        if (is_int($data->yellowCards)) {
            $value_9 = $data->yellowCards;
        } elseif (is_null($data->yellowCards)) {
            $value_9 = $data->yellowCards;
        }
        $dataArray['yellowCards'] = $value_9;
        $value_10 = $data->yellowRedCards;
        if (is_int($data->yellowRedCards)) {
            $value_10 = $data->yellowRedCards;
        } elseif (is_null($data->yellowRedCards)) {
            $value_10 = $data->yellowRedCards;
        }
        $dataArray['yellowRedCards'] = $value_10;
        $value_11 = $data->redCards;
        if (is_int($data->redCards)) {
            $value_11 = $data->redCards;
        } elseif (is_null($data->redCards)) {
            $value_11 = $data->redCards;
        }
        $dataArray['redCards'] = $value_11;
        foreach ($data->additionalPropertyEntries() as $key => $value_12) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_12;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\PersonMatchAggregations::class => false];
    }
}