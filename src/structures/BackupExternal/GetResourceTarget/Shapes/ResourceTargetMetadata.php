<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetResourceTarget\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ResourceTargetMetadataForMssqlDatabase|null $MssqlDatabase
 * @property ResourceTargetMetadataForNasFilesystem|null $NasFilesystem
 * @property ResourceTargetMetadataForOracledbDatabase|null $OracledbDatabase
 * @property ResourceTargetMetadataForServerFilesystem|null $ServerFilesystem
 * @property ResourceTargetMetadataForVmwareVm|null $VmwareVm
 */
class ResourceTargetMetadata extends Shape
{
    /**
     * @param array{
     *     MssqlDatabase?: ResourceTargetMetadataForMssqlDatabase|null,
     *     NasFilesystem?: ResourceTargetMetadataForNasFilesystem|null,
     *     OracledbDatabase?: ResourceTargetMetadataForOracledbDatabase|null,
     *     ServerFilesystem?: ResourceTargetMetadataForServerFilesystem|null,
     *     VmwareVm?: ResourceTargetMetadataForVmwareVm|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
