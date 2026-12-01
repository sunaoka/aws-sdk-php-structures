<?php

namespace Sunaoka\Aws\Structures\mgn\UpdateLaunchConfigurationDefaults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'io1'|'io2'|'gp3'|'gp2'|'st1'|'sc1'|'standard'|'gp3a'|'io2a'|null $volumeType
 * @property int<100, 80000>|null $iops
 * @property int<125, 2000>|null $throughput
 * @property int<100, 300>|null $volumeInitializationRate
 * @property 'ENABLED'|'DISABLED'|null $deleteOnTermination
 */
class SourceServerVolumeConfiguration extends Shape
{
    /**
     * @param array{
     *     volumeType?: 'io1'|'io2'|'gp3'|'gp2'|'st1'|'sc1'|'standard'|'gp3a'|'io2a'|null,
     *     iops?: int<100, 80000>|null,
     *     throughput?: int<125, 2000>|null,
     *     volumeInitializationRate?: int<100, 300>|null,
     *     deleteOnTermination?: 'ENABLED'|'DISABLED'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
