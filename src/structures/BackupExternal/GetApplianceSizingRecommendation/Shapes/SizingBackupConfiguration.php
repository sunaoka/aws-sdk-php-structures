<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetApplianceSizingRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SizingStandardBackupConfiguration|null $VmwareVm
 * @property SizingDatabaseBackupConfiguration|null $MssqlDatabase
 * @property SizingDatabaseBackupConfiguration|null $OracleDatabase
 * @property SizingNasBackupConfiguration|null $Nas
 * @property SizingStandardBackupConfiguration|null $PhysicalServer
 */
class SizingBackupConfiguration extends Shape
{
    /**
     * @param array{
     *     VmwareVm?: SizingStandardBackupConfiguration|null,
     *     MssqlDatabase?: SizingDatabaseBackupConfiguration|null,
     *     OracleDatabase?: SizingDatabaseBackupConfiguration|null,
     *     Nas?: SizingNasBackupConfiguration|null,
     *     PhysicalServer?: SizingStandardBackupConfiguration|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
