<?php

namespace Sunaoka\Aws\Structures\BackupExternal\CreateResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $AlternativeEndpoint
 * @property string $Endpoint
 */
class ResourceProviderConfigurationForOracledbCluster extends Shape
{
    /**
     * @param array{
     *     AlternativeEndpoint?: string|null,
     *     Endpoint: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
