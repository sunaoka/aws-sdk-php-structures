<?php

namespace Sunaoka\Aws\Structures\Glue\BatchGetDataQualityResultV2\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string>|null $BinEdges
 * @property list<int>|null $Count
 * @property string|null $DataType
 * @property int|null $NullCount
 * @property int|null $TailCount
 */
class DistributionData extends Shape
{
    /**
     * @param array{
     *     BinEdges?: list<string>|null,
     *     Count?: list<int>|null,
     *     DataType?: string|null,
     *     NullCount?: int|null,
     *     TailCount?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
