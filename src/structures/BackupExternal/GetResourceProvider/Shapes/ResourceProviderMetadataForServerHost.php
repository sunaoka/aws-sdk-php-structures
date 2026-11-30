<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $LogicalSizeInBytes
 * @property string|null $OsName
 * @property string|null $OsType
 */
class ResourceProviderMetadataForServerHost extends Shape
{
    /**
     * @param array{
     *     LogicalSizeInBytes?: int|null,
     *     OsName?: string|null,
     *     OsType?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
