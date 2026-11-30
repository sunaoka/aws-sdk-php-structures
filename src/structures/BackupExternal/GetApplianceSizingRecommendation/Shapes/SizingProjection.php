<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetApplianceSizingRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int $Year
 * @property int $RequiredNodeCount
 * @property double $DataStorageSizeTiBPerNode
 * @property double $MetadataStorageSizeTiBPerNode
 */
class SizingProjection extends Shape
{
    /**
     * @param array{
     *     Year: int,
     *     RequiredNodeCount: int,
     *     DataStorageSizeTiBPerNode: double,
     *     MetadataStorageSizeTiBPerNode: double
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
