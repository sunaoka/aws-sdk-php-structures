<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeVolumeStatus\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<VolumeStatusAction>|null $Actions
 * @property string|null $AvailabilityZone
 * @property string|null $OutpostArn
 * @property list<VolumeStatusEvent>|null $Events
 * @property string|null $VolumeId
 * @property VolumeStatusInfo|null $VolumeStatus
 * @property list<VolumeStatusAttachmentStatus>|null $AttachmentStatuses
 * @property InitializationStatusDetails|null $InitializationStatusDetails
 * @property string|null $AvailabilityZoneId
 * @property OperatorResponse|null $Operator
 * @property MultiAvailabilityZoneStatusDetails|null $MultiAvailabilityZoneStatusDetails
 */
class VolumeStatusItem extends Shape
{
    /**
     * @param array{
     *     Actions?: list<VolumeStatusAction>|null,
     *     AvailabilityZone?: string|null,
     *     OutpostArn?: string|null,
     *     Events?: list<VolumeStatusEvent>|null,
     *     VolumeId?: string|null,
     *     VolumeStatus?: VolumeStatusInfo|null,
     *     AttachmentStatuses?: list<VolumeStatusAttachmentStatus>|null,
     *     InitializationStatusDetails?: InitializationStatusDetails|null,
     *     AvailabilityZoneId?: string|null,
     *     Operator?: OperatorResponse|null,
     *     MultiAvailabilityZoneStatusDetails?: MultiAvailabilityZoneStatusDetails|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
