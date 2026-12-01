<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVolumeStatus\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'in-sync'|'out-of-sync'|'catching-up'|'insufficient-data'|null $ReplicationDataState
 * @property 'ready'|'not-ready'|'insufficient-data'|null $FailoverReadiness
 * @property int<0, 100>|null $CatchupProgress
 * @property int|null $CatchupTotalBytes
 */
class MultiAvailabilityZoneStatusDetails extends Shape
{
    /**
     * @param array{
     *     ReplicationDataState?: 'in-sync'|'out-of-sync'|'catching-up'|'insufficient-data'|null,
     *     FailoverReadiness?: 'ready'|'not-ready'|'insufficient-data'|null,
     *     CatchupProgress?: int<0, 100>|null,
     *     CatchupTotalBytes?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
