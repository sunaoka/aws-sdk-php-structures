<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateLaunchTemplateVersion\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'multi-az-1'|null $ConfigurationType
 * @property list<StandbyVolumeAvailabilityZoneRequest>|null $StandbyAvailabilityZones
 */
class MultiAvailabilityZoneVolumeConfigurationRequest extends Shape
{
    /**
     * @param array{
     *     ConfigurationType?: 'multi-az-1'|null,
     *     StandbyAvailabilityZones?: list<StandbyVolumeAvailabilityZoneRequest>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
