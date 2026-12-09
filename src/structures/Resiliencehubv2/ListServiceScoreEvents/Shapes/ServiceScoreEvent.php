<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\ListServiceScoreEvents\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $eventId
 * @property \Aws\Api\DateTimeResult $timestamp
 * @property string $serviceArn
 * @property 'FAILURE_MODE_ASSESSMENT_COMPLETED'|'FAILURE_MODE_FINDING_CHANGED'|'TEST_RUN_COMPLETED'|'FAILURE_MODE_ASSESSMENT_RECENCY_THRESHOLD_CROSSED'|'SCORING_CONFIGURATION_CHANGED' $eventType
 * @property double|null $oldScore
 * @property double|null $newScore
 * @property 'GOOD'|'FAIR'|'NEEDS_ATTENTION'|null $band
 * @property ServiceScoreEventDetails|null $eventDetails
 */
class ServiceScoreEvent extends Shape
{
    /**
     * @param array{
     *     eventId: string,
     *     timestamp: \Aws\Api\DateTimeResult,
     *     serviceArn: string,
     *     eventType: 'FAILURE_MODE_ASSESSMENT_COMPLETED'|'FAILURE_MODE_FINDING_CHANGED'|'TEST_RUN_COMPLETED'|'FAILURE_MODE_ASSESSMENT_RECENCY_THRESHOLD_CROSSED'|'SCORING_CONFIGURATION_CHANGED',
     *     oldScore?: double|null,
     *     newScore?: double|null,
     *     band?: 'GOOD'|'FAIR'|'NEEDS_ATTENTION'|null,
     *     eventDetails?: ServiceScoreEventDetails|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
