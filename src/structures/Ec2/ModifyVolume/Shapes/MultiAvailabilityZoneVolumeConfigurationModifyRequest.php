<?php

namespace Sunaoka\Aws\Structures\Ec2\ModifyVolume\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'multi-az-1'|null $ConfigurationType
 * @property bool|null $ForceDetachStandby
 * @property list<StandbyVolumeAvailabilityZoneRequest>|null $StandbyAvailabilityZones
 */
class MultiAvailabilityZoneVolumeConfigurationModifyRequest extends Shape
{
    /**
     * @param array{
     *     ConfigurationType?: 'multi-az-1'|null,
     *     ForceDetachStandby?: bool|null,
     *     StandbyAvailabilityZones?: list<StandbyVolumeAvailabilityZoneRequest>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
