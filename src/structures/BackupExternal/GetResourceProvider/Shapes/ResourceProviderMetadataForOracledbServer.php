<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $DatabaseCount
 * @property string|null $OsName
 * @property string|null $SoftwareVersion
 */
class ResourceProviderMetadataForOracledbServer extends Shape
{
    /**
     * @param array{
     *     DatabaseCount?: int|null,
     *     OsName?: string|null,
     *     SoftwareVersion?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
