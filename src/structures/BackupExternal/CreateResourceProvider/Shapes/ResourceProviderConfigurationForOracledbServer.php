<?php

namespace Sunaoka\Aws\Structures\BackupExternal\CreateResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Endpoint
 */
class ResourceProviderConfigurationForOracledbServer extends Shape
{
    /**
     * @param array{Endpoint: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
