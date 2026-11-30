<?php

namespace Sunaoka\Aws\Structures\Glue\UpdateCatalog\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $RoleArn
 * @property AssetsSyncConfiguration|null $AssetsSyncConfiguration
 * @property LineageSyncConfiguration|null $LineageSyncConfiguration
 */
class SyncConfiguration extends Shape
{
    /**
     * @param array{
     *     RoleArn: string,
     *     AssetsSyncConfiguration?: AssetsSyncConfiguration|null,
     *     LineageSyncConfiguration?: LineageSyncConfiguration|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
