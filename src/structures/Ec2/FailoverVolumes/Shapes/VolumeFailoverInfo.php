<?php

namespace Sunaoka\Aws\Structures\Ec2\FailoverVolumes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $VolumeId
 * @property string|null $SourceActiveAvailabilityZone
 * @property string|null $SourceActiveAvailabilityZoneId
 * @property list<FailoverAvailabilityZone>|null $SourceStandbyAvailabilityZones
 * @property string|null $TargetActiveAvailabilityZone
 * @property string|null $TargetActiveAvailabilityZoneId
 * @property list<FailoverAvailabilityZone>|null $TargetStandbyAvailabilityZones
 */
class VolumeFailoverInfo extends Shape
{
    /**
     * @param array{
     *     VolumeId?: string|null,
     *     SourceActiveAvailabilityZone?: string|null,
     *     SourceActiveAvailabilityZoneId?: string|null,
     *     SourceStandbyAvailabilityZones?: list<FailoverAvailabilityZone>|null,
     *     TargetActiveAvailabilityZone?: string|null,
     *     TargetActiveAvailabilityZoneId?: string|null,
     *     TargetStandbyAvailabilityZones?: list<FailoverAvailabilityZone>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
