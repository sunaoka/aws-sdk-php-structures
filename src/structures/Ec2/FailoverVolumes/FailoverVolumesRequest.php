<?php

namespace Sunaoka\Aws\Structures\Ec2\FailoverVolumes;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $VolumeId
 * @property string|null $InstanceId
 * @property string|null $SourceActiveAvailabilityZone
 * @property string|null $SourceActiveAvailabilityZoneId
 * @property bool|null $DryRun
 */
class FailoverVolumesRequest extends Request
{
    /**
     * @param array{
     *     VolumeId?: string|null,
     *     InstanceId?: string|null,
     *     SourceActiveAvailabilityZone?: string|null,
     *     SourceActiveAvailabilityZoneId?: string|null,
     *     DryRun?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
