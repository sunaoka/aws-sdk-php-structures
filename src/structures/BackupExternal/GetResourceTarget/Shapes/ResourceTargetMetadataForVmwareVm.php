<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetResourceTarget\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $GuestOsType
 * @property string|null $IpAddress
 * @property int|null $LogicalSizeInBytes
 * @property string|null $ResourcePoolPath
 * @property string|null $VirtualHardwareVersion
 * @property string|null $VmFolderPath
 * @property string|null $VmName
 * @property string|null $VmMoId
 * @property string|null $VmwareToolsStatus
 */
class ResourceTargetMetadataForVmwareVm extends Shape
{
    /**
     * @param array{
     *     GuestOsType?: string|null,
     *     IpAddress?: string|null,
     *     LogicalSizeInBytes?: int|null,
     *     ResourcePoolPath?: string|null,
     *     VirtualHardwareVersion?: string|null,
     *     VmFolderPath?: string|null,
     *     VmName?: string|null,
     *     VmMoId?: string|null,
     *     VmwareToolsStatus?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
