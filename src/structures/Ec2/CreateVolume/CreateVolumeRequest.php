<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateVolume;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $AvailabilityZone
 * @property string|null $AvailabilityZoneId
 * @property bool|null $Encrypted
 * @property int|null $Iops
 * @property string|null $KmsKeyId
 * @property string|null $OutpostArn
 * @property int|null $Size
 * @property string|null $SnapshotId
 * @property 'standard'|'io1'|'io2'|'gp2'|'sc1'|'st1'|'gp3'|'gp3a'|'io2a'|null $VolumeType
 * @property list<Shapes\TagSpecification>|null $TagSpecifications
 * @property bool|null $MultiAttachEnabled
 * @property int|null $Throughput
 * @property string|null $ClientToken
 * @property Shapes\VolumePlacement|null $VolumePlacement
 * @property int|null $VolumeInitializationRate
 * @property Shapes\OperatorRequest|null $Operator
 * @property Shapes\MultiAvailabilityZoneVolumeConfigurationRequest|null $MultiAvailabilityZoneConfiguration
 * @property 'enabled'|'disabled'|null $TrimOnAttach
 * @property bool|null $DryRun
 */
class CreateVolumeRequest extends Request
{
    /**
     * @param array{
     *     AvailabilityZone?: string|null,
     *     AvailabilityZoneId?: string|null,
     *     Encrypted?: bool|null,
     *     Iops?: int|null,
     *     KmsKeyId?: string|null,
     *     OutpostArn?: string|null,
     *     Size?: int|null,
     *     SnapshotId?: string|null,
     *     VolumeType?: 'standard'|'io1'|'io2'|'gp2'|'sc1'|'st1'|'gp3'|'gp3a'|'io2a'|null,
     *     TagSpecifications?: list<Shapes\TagSpecification>|null,
     *     MultiAttachEnabled?: bool|null,
     *     Throughput?: int|null,
     *     ClientToken?: string|null,
     *     VolumePlacement?: Shapes\VolumePlacement|null,
     *     VolumeInitializationRate?: int|null,
     *     Operator?: Shapes\OperatorRequest|null,
     *     MultiAvailabilityZoneConfiguration?: Shapes\MultiAvailabilityZoneVolumeConfigurationRequest|null,
     *     TrimOnAttach?: 'enabled'|'disabled'|null,
     *     DryRun?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
