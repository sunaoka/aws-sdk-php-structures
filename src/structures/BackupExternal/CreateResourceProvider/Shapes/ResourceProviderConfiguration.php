<?php

namespace Sunaoka\Aws\Structures\BackupExternal\CreateResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ResourceProviderConfigurationForMssqlServer|null $MssqlServer
 * @property ResourceProviderConfigurationForNasShare|null $NasShare
 * @property ResourceProviderConfigurationForOracledbServer|null $OracledbServer
 * @property ResourceProviderConfigurationForOracledbCluster|null $OracledbCluster
 * @property ResourceProviderConfigurationForServerHost|null $ServerHost
 * @property ResourceProviderConfigurationForVmwareEsxi|null $VmwareEsxi
 * @property ResourceProviderConfigurationForVmwareVcenter|null $VmwareVcenter
 */
class ResourceProviderConfiguration extends Shape
{
    /**
     * @param array{
     *     MssqlServer?: ResourceProviderConfigurationForMssqlServer|null,
     *     NasShare?: ResourceProviderConfigurationForNasShare|null,
     *     OracledbServer?: ResourceProviderConfigurationForOracledbServer|null,
     *     OracledbCluster?: ResourceProviderConfigurationForOracledbCluster|null,
     *     ServerHost?: ResourceProviderConfigurationForServerHost|null,
     *     VmwareEsxi?: ResourceProviderConfigurationForVmwareEsxi|null,
     *     VmwareVcenter?: ResourceProviderConfigurationForVmwareVcenter|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
