<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\ListRecoveryPoints\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $recoveryPointId
 * @property \Aws\Api\DateTimeResult|null $recoveryPointCreateTime
 * @property double|null $totalSizeInMegaBytes
 * @property string|null $namespaceName
 * @property string|null $workgroupName
 * @property string|null $namespaceArn
 */
class RecoveryPoint extends Shape
{
    /**
     * @param array{
     *     recoveryPointId?: string|null,
     *     recoveryPointCreateTime?: \Aws\Api\DateTimeResult|null,
     *     totalSizeInMegaBytes?: double|null,
     *     namespaceName?: string|null,
     *     workgroupName?: string|null,
     *     namespaceArn?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
