<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\ListPolicies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, 129600>|null $rtoInMinutes
 * @property int<0, 129600>|null $rpoInMinutes
 * @property 'ACTIVE_ACTIVE'|'HOT_STANDBY'|'WARM_STANDBY'|'PILOT_LIGHT'|'BACKUP_AND_RESTORE'|null $disasterRecoveryApproach
 */
class MultiRegionTargets extends Shape
{
    /**
     * @param array{
     *     rtoInMinutes?: int<0, 129600>|null,
     *     rpoInMinutes?: int<0, 129600>|null,
     *     disasterRecoveryApproach?: 'ACTIVE_ACTIVE'|'HOT_STANDBY'|'WARM_STANDBY'|'PILOT_LIGHT'|'BACKUP_AND_RESTORE'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
