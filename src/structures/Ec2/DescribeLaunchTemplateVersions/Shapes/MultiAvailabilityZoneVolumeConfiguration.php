<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeLaunchTemplateVersions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'multi-az-1'|null $ConfigurationType
 * @property list<StandbyVolumeAvailabilityZone>|null $StandbyAvailabilityZones
 */
class MultiAvailabilityZoneVolumeConfiguration extends Shape
{
    /**
     * @param array{
     *     ConfigurationType?: 'multi-az-1'|null,
     *     StandbyAvailabilityZones?: list<StandbyVolumeAvailabilityZone>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
