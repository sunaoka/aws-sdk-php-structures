<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $ClusterNodeCount
 * @property int|null $DatabaseCount
 */
class ResourceProviderMetadataForOracledbCluster extends Shape
{
    /**
     * @param array{
     *     ClusterNodeCount?: int|null,
     *     DatabaseCount?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
