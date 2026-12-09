<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetScoringConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENABLED'|'DISABLED'|null $status
 * @property int<0, 100>|null $weight
 * @property int<1, 90>|null $stalenessThresholdDays
 */
class FailureModeAssessmentRecencySignal extends Shape
{
    /**
     * @param array{
     *     status?: 'ENABLED'|'DISABLED'|null,
     *     weight?: int<0, 100>|null,
     *     stalenessThresholdDays?: int<1, 90>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
