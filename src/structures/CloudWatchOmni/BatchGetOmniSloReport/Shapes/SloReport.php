<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\BatchGetOmniSloReport\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $sloId
 * @property SloReportState $state
 * @property \Aws\Api\DateTimeResult $measuredAt
 * @property double|null $attainment
 * @property double|null $errorBudgetConsumedRatio
 * @property SloReportBurnRate|null $burnRate
 */
class SloReport extends Shape
{
    /**
     * @param array{
     *     sloId: string,
     *     state: SloReportState,
     *     measuredAt: \Aws\Api\DateTimeResult,
     *     attainment?: double|null,
     *     errorBudgetConsumedRatio?: double|null,
     *     burnRate?: SloReportBurnRate|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
