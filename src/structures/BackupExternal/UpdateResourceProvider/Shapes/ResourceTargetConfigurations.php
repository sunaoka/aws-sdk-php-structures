<?php

namespace Sunaoka\Aws\Structures\BackupExternal\UpdateResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ResourceTargetConfigurationForMssqlDatabase|null $MssqlDatabase
 * @property ResourceTargetConfigurationForNasFilesystem|null $NasFilesystem
 * @property ResourceTargetConfigurationForOracledbDatabase|null $OracledbDatabase
 * @property ResourceTargetConfigurationForServerFilesystem|null $ServerFilesystem
 * @property ResourceTargetConfigurationForVmwareVm|null $VmwareVm
 */
class ResourceTargetConfigurations extends Shape
{
    /**
     * @param array{
     *     MssqlDatabase?: ResourceTargetConfigurationForMssqlDatabase|null,
     *     NasFilesystem?: ResourceTargetConfigurationForNasFilesystem|null,
     *     OracledbDatabase?: ResourceTargetConfigurationForOracledbDatabase|null,
     *     ServerFilesystem?: ResourceTargetConfigurationForServerFilesystem|null,
     *     VmwareVm?: ResourceTargetConfigurationForVmwareVm|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
