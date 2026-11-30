<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ResourceProviderMetadataForMssqlServer|null $MssqlServer
 * @property ResourceProviderMetadataForNasShare|null $NasShare
 * @property ResourceProviderMetadataForOracledbServer|null $OracledbServer
 * @property ResourceProviderMetadataForOracledbCluster|null $OracledbCluster
 * @property ResourceProviderMetadataForServerHost|null $ServerHost
 * @property ResourceProviderMetadataForVmwareEsxi|null $VmwareEsxi
 * @property ResourceProviderMetadataForVmwareVcenter|null $VmwareVcenter
 */
class ResourceProviderMetadata extends Shape
{
    /**
     * @param array{
     *     MssqlServer?: ResourceProviderMetadataForMssqlServer|null,
     *     NasShare?: ResourceProviderMetadataForNasShare|null,
     *     OracledbServer?: ResourceProviderMetadataForOracledbServer|null,
     *     OracledbCluster?: ResourceProviderMetadataForOracledbCluster|null,
     *     ServerHost?: ResourceProviderMetadataForServerHost|null,
     *     VmwareEsxi?: ResourceProviderMetadataForVmwareEsxi|null,
     *     VmwareVcenter?: ResourceProviderMetadataForVmwareVcenter|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
