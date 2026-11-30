<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateAlert\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $sloId
 * @property SloAlertCondition|null $condition
 * @property AlertEvaluation|null $evaluation
 * @property NoData|null $noData
 */
class SloRule extends Shape
{
    /**
     * @param array{
     *     sloId?: string|null,
     *     condition?: SloAlertCondition|null,
     *     evaluation?: AlertEvaluation|null,
     *     noData?: NoData|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
