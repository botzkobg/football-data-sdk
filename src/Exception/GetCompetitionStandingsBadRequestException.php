<?php

namespace ScoreWiz\FootballDataSdk\Exception;

class GetCompetitionStandingsBadRequestException extends BadRequestException
{
    public function __construct(
        /**
         * @var \ScoreWiz\FootballDataSdk\Model\Error
         */
        private readonly \ScoreWiz\FootballDataSdk\Model\Error $error,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Malformed request, e.g. a filter value of the wrong type.');
    }
    public function getError(): \ScoreWiz\FootballDataSdk\Model\Error
    {
        return $this->error;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}