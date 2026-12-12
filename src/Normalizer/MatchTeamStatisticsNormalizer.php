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
class MatchTeamStatisticsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \ScoreWiz\FootballDataSdk\Model\MatchTeamStatistics::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \ScoreWiz\FootballDataSdk\Model\MatchTeamStatistics::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \ScoreWiz\FootballDataSdk\Model\MatchTeamStatistics();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('corner_kicks', $data) && $data['corner_kicks'] !== null) {
            $value = $data['corner_kicks'];
            if (is_int($data['corner_kicks'])) {
                $value = $data['corner_kicks'];
            } elseif (is_null($data['corner_kicks'])) {
                $value = $data['corner_kicks'];
            }
            $object->cornerKicks = $value;
            unset($data['corner_kicks']);
        }
        elseif (\array_key_exists('corner_kicks', $data)) {
            $object->cornerKicks = null;
            unset($data['corner_kicks']);
        }
        if (\array_key_exists('free_kicks', $data) && $data['free_kicks'] !== null) {
            $value_1 = $data['free_kicks'];
            if (is_int($data['free_kicks'])) {
                $value_1 = $data['free_kicks'];
            } elseif (is_null($data['free_kicks'])) {
                $value_1 = $data['free_kicks'];
            }
            $object->freeKicks = $value_1;
            unset($data['free_kicks']);
        }
        elseif (\array_key_exists('free_kicks', $data)) {
            $object->freeKicks = null;
            unset($data['free_kicks']);
        }
        if (\array_key_exists('goal_kicks', $data) && $data['goal_kicks'] !== null) {
            $value_2 = $data['goal_kicks'];
            if (is_int($data['goal_kicks'])) {
                $value_2 = $data['goal_kicks'];
            } elseif (is_null($data['goal_kicks'])) {
                $value_2 = $data['goal_kicks'];
            }
            $object->goalKicks = $value_2;
            unset($data['goal_kicks']);
        }
        elseif (\array_key_exists('goal_kicks', $data)) {
            $object->goalKicks = null;
            unset($data['goal_kicks']);
        }
        if (\array_key_exists('offsides', $data) && $data['offsides'] !== null) {
            $value_3 = $data['offsides'];
            if (is_int($data['offsides'])) {
                $value_3 = $data['offsides'];
            } elseif (is_null($data['offsides'])) {
                $value_3 = $data['offsides'];
            }
            $object->offsides = $value_3;
            unset($data['offsides']);
        }
        elseif (\array_key_exists('offsides', $data)) {
            $object->offsides = null;
            unset($data['offsides']);
        }
        if (\array_key_exists('fouls', $data) && $data['fouls'] !== null) {
            $value_4 = $data['fouls'];
            if (is_int($data['fouls'])) {
                $value_4 = $data['fouls'];
            } elseif (is_null($data['fouls'])) {
                $value_4 = $data['fouls'];
            }
            $object->fouls = $value_4;
            unset($data['fouls']);
        }
        elseif (\array_key_exists('fouls', $data)) {
            $object->fouls = null;
            unset($data['fouls']);
        }
        if (\array_key_exists('ball_possession', $data) && $data['ball_possession'] !== null) {
            $value_5 = $data['ball_possession'];
            if (is_int($data['ball_possession'])) {
                $value_5 = $data['ball_possession'];
            } elseif (is_null($data['ball_possession'])) {
                $value_5 = $data['ball_possession'];
            }
            $object->ballPossession = $value_5;
            unset($data['ball_possession']);
        }
        elseif (\array_key_exists('ball_possession', $data)) {
            $object->ballPossession = null;
            unset($data['ball_possession']);
        }
        if (\array_key_exists('saves', $data) && $data['saves'] !== null) {
            $value_6 = $data['saves'];
            if (is_int($data['saves'])) {
                $value_6 = $data['saves'];
            } elseif (is_null($data['saves'])) {
                $value_6 = $data['saves'];
            }
            $object->saves = $value_6;
            unset($data['saves']);
        }
        elseif (\array_key_exists('saves', $data)) {
            $object->saves = null;
            unset($data['saves']);
        }
        if (\array_key_exists('throw_ins', $data) && $data['throw_ins'] !== null) {
            $value_7 = $data['throw_ins'];
            if (is_int($data['throw_ins'])) {
                $value_7 = $data['throw_ins'];
            } elseif (is_null($data['throw_ins'])) {
                $value_7 = $data['throw_ins'];
            }
            $object->throwIns = $value_7;
            unset($data['throw_ins']);
        }
        elseif (\array_key_exists('throw_ins', $data)) {
            $object->throwIns = null;
            unset($data['throw_ins']);
        }
        if (\array_key_exists('shots', $data) && $data['shots'] !== null) {
            $value_8 = $data['shots'];
            if (is_int($data['shots'])) {
                $value_8 = $data['shots'];
            } elseif (is_null($data['shots'])) {
                $value_8 = $data['shots'];
            }
            $object->shots = $value_8;
            unset($data['shots']);
        }
        elseif (\array_key_exists('shots', $data)) {
            $object->shots = null;
            unset($data['shots']);
        }
        if (\array_key_exists('shots_on_goal', $data) && $data['shots_on_goal'] !== null) {
            $value_9 = $data['shots_on_goal'];
            if (is_int($data['shots_on_goal'])) {
                $value_9 = $data['shots_on_goal'];
            } elseif (is_null($data['shots_on_goal'])) {
                $value_9 = $data['shots_on_goal'];
            }
            $object->shotsOnGoal = $value_9;
            unset($data['shots_on_goal']);
        }
        elseif (\array_key_exists('shots_on_goal', $data)) {
            $object->shotsOnGoal = null;
            unset($data['shots_on_goal']);
        }
        if (\array_key_exists('shots_off_goal', $data) && $data['shots_off_goal'] !== null) {
            $value_10 = $data['shots_off_goal'];
            if (is_int($data['shots_off_goal'])) {
                $value_10 = $data['shots_off_goal'];
            } elseif (is_null($data['shots_off_goal'])) {
                $value_10 = $data['shots_off_goal'];
            }
            $object->shotsOffGoal = $value_10;
            unset($data['shots_off_goal']);
        }
        elseif (\array_key_exists('shots_off_goal', $data)) {
            $object->shotsOffGoal = null;
            unset($data['shots_off_goal']);
        }
        if (\array_key_exists('yellow_cards', $data) && $data['yellow_cards'] !== null) {
            $value_11 = $data['yellow_cards'];
            if (is_int($data['yellow_cards'])) {
                $value_11 = $data['yellow_cards'];
            } elseif (is_null($data['yellow_cards'])) {
                $value_11 = $data['yellow_cards'];
            }
            $object->yellowCards = $value_11;
            unset($data['yellow_cards']);
        }
        elseif (\array_key_exists('yellow_cards', $data)) {
            $object->yellowCards = null;
            unset($data['yellow_cards']);
        }
        if (\array_key_exists('yellow_red_cards', $data) && $data['yellow_red_cards'] !== null) {
            $value_12 = $data['yellow_red_cards'];
            if (is_int($data['yellow_red_cards'])) {
                $value_12 = $data['yellow_red_cards'];
            } elseif (is_null($data['yellow_red_cards'])) {
                $value_12 = $data['yellow_red_cards'];
            }
            $object->yellowRedCards = $value_12;
            unset($data['yellow_red_cards']);
        }
        elseif (\array_key_exists('yellow_red_cards', $data)) {
            $object->yellowRedCards = null;
            unset($data['yellow_red_cards']);
        }
        if (\array_key_exists('red_cards', $data) && $data['red_cards'] !== null) {
            $value_13 = $data['red_cards'];
            if (is_int($data['red_cards'])) {
                $value_13 = $data['red_cards'];
            } elseif (is_null($data['red_cards'])) {
                $value_13 = $data['red_cards'];
            }
            $object->redCards = $value_13;
            unset($data['red_cards']);
        }
        elseif (\array_key_exists('red_cards', $data)) {
            $object->redCards = null;
            unset($data['red_cards']);
        }
        foreach ($data as $key => $value_14) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_14;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('cornerKicks', get_object_vars($data)) && null !== ($data->cornerKicks ?? null)) {
            $value = $data->cornerKicks;
            if (is_int($data->cornerKicks)) {
                $value = $data->cornerKicks;
            } elseif (is_null($data->cornerKicks)) {
                $value = $data->cornerKicks;
            }
            $dataArray['corner_kicks'] = $value;
        }
        if (array_key_exists('freeKicks', get_object_vars($data)) && null !== ($data->freeKicks ?? null)) {
            $value_1 = $data->freeKicks;
            if (is_int($data->freeKicks)) {
                $value_1 = $data->freeKicks;
            } elseif (is_null($data->freeKicks)) {
                $value_1 = $data->freeKicks;
            }
            $dataArray['free_kicks'] = $value_1;
        }
        if (array_key_exists('goalKicks', get_object_vars($data)) && null !== ($data->goalKicks ?? null)) {
            $value_2 = $data->goalKicks;
            if (is_int($data->goalKicks)) {
                $value_2 = $data->goalKicks;
            } elseif (is_null($data->goalKicks)) {
                $value_2 = $data->goalKicks;
            }
            $dataArray['goal_kicks'] = $value_2;
        }
        if (array_key_exists('offsides', get_object_vars($data)) && null !== ($data->offsides ?? null)) {
            $value_3 = $data->offsides;
            if (is_int($data->offsides)) {
                $value_3 = $data->offsides;
            } elseif (is_null($data->offsides)) {
                $value_3 = $data->offsides;
            }
            $dataArray['offsides'] = $value_3;
        }
        if (array_key_exists('fouls', get_object_vars($data)) && null !== ($data->fouls ?? null)) {
            $value_4 = $data->fouls;
            if (is_int($data->fouls)) {
                $value_4 = $data->fouls;
            } elseif (is_null($data->fouls)) {
                $value_4 = $data->fouls;
            }
            $dataArray['fouls'] = $value_4;
        }
        if (array_key_exists('ballPossession', get_object_vars($data)) && null !== ($data->ballPossession ?? null)) {
            $value_5 = $data->ballPossession;
            if (is_int($data->ballPossession)) {
                $value_5 = $data->ballPossession;
            } elseif (is_null($data->ballPossession)) {
                $value_5 = $data->ballPossession;
            }
            $dataArray['ball_possession'] = $value_5;
        }
        if (array_key_exists('saves', get_object_vars($data)) && null !== ($data->saves ?? null)) {
            $value_6 = $data->saves;
            if (is_int($data->saves)) {
                $value_6 = $data->saves;
            } elseif (is_null($data->saves)) {
                $value_6 = $data->saves;
            }
            $dataArray['saves'] = $value_6;
        }
        if (array_key_exists('throwIns', get_object_vars($data)) && null !== ($data->throwIns ?? null)) {
            $value_7 = $data->throwIns;
            if (is_int($data->throwIns)) {
                $value_7 = $data->throwIns;
            } elseif (is_null($data->throwIns)) {
                $value_7 = $data->throwIns;
            }
            $dataArray['throw_ins'] = $value_7;
        }
        if (array_key_exists('shots', get_object_vars($data)) && null !== ($data->shots ?? null)) {
            $value_8 = $data->shots;
            if (is_int($data->shots)) {
                $value_8 = $data->shots;
            } elseif (is_null($data->shots)) {
                $value_8 = $data->shots;
            }
            $dataArray['shots'] = $value_8;
        }
        if (array_key_exists('shotsOnGoal', get_object_vars($data)) && null !== ($data->shotsOnGoal ?? null)) {
            $value_9 = $data->shotsOnGoal;
            if (is_int($data->shotsOnGoal)) {
                $value_9 = $data->shotsOnGoal;
            } elseif (is_null($data->shotsOnGoal)) {
                $value_9 = $data->shotsOnGoal;
            }
            $dataArray['shots_on_goal'] = $value_9;
        }
        if (array_key_exists('shotsOffGoal', get_object_vars($data)) && null !== ($data->shotsOffGoal ?? null)) {
            $value_10 = $data->shotsOffGoal;
            if (is_int($data->shotsOffGoal)) {
                $value_10 = $data->shotsOffGoal;
            } elseif (is_null($data->shotsOffGoal)) {
                $value_10 = $data->shotsOffGoal;
            }
            $dataArray['shots_off_goal'] = $value_10;
        }
        if (array_key_exists('yellowCards', get_object_vars($data)) && null !== ($data->yellowCards ?? null)) {
            $value_11 = $data->yellowCards;
            if (is_int($data->yellowCards)) {
                $value_11 = $data->yellowCards;
            } elseif (is_null($data->yellowCards)) {
                $value_11 = $data->yellowCards;
            }
            $dataArray['yellow_cards'] = $value_11;
        }
        if (array_key_exists('yellowRedCards', get_object_vars($data)) && null !== ($data->yellowRedCards ?? null)) {
            $value_12 = $data->yellowRedCards;
            if (is_int($data->yellowRedCards)) {
                $value_12 = $data->yellowRedCards;
            } elseif (is_null($data->yellowRedCards)) {
                $value_12 = $data->yellowRedCards;
            }
            $dataArray['yellow_red_cards'] = $value_12;
        }
        if (array_key_exists('redCards', get_object_vars($data)) && null !== ($data->redCards ?? null)) {
            $value_13 = $data->redCards;
            if (is_int($data->redCards)) {
                $value_13 = $data->redCards;
            } elseif (is_null($data->redCards)) {
                $value_13 = $data->redCards;
            }
            $dataArray['red_cards'] = $value_13;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_14) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_14;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\ScoreWiz\FootballDataSdk\Model\MatchTeamStatistics::class => false];
    }
}