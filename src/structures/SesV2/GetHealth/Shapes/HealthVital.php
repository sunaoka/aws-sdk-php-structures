<?php

namespace Sunaoka\Aws\Structures\SesV2\GetHealth\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'READINESS'|'DELIVERY'|'ENGAGEMENT' $VitalName
 * @property 'HEALTHY'|'INFO'|'WARNING'|'INSUFFICIENT_DATA'|'DISABLED' $Status
 * @property 'PENDING'|'STALE'|'NOT_APPLICABLE'|'PROBATION'|'SHUTDOWN'|null $Reason
 * @property int<0, 100>|null $Score
 * @property int<0, 100>|null $MaxScore
 * @property list<HealthIssue> $Issues
 */
class HealthVital extends Shape
{
    /**
     * @param array{
     *     VitalName: 'READINESS'|'DELIVERY'|'ENGAGEMENT',
     *     Status: 'HEALTHY'|'INFO'|'WARNING'|'INSUFFICIENT_DATA'|'DISABLED',
     *     Reason?: 'PENDING'|'STALE'|'NOT_APPLICABLE'|'PROBATION'|'SHUTDOWN'|null,
     *     Score?: int<0, 100>|null,
     *     MaxScore?: int<0, 100>|null,
     *     Issues: list<HealthIssue>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
