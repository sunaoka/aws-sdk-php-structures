<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $DatabaseCount
 * @property int<0, max>|null $InstanceCount
 * @property string|null $OsName
 * @property string|null $OsType
 */
class ResourceProviderMetadataForMssqlServer extends Shape
{
    /**
     * @param array{
     *     DatabaseCount?: int|null,
     *     InstanceCount?: int<0, max>|null,
     *     OsName?: string|null,
     *     OsType?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
