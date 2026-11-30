<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\BatchGetOmniSloReport;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $spaceId
 * @property list<string> $sloIds
 * @property Shapes\SloReportBurnRateInput|null $burnRate
 */
class BatchGetOmniSloReportRequest extends Request
{
    /**
     * @param array{
     *     spaceId: string,
     *     sloIds: list<string>,
     *     burnRate?: Shapes\SloReportBurnRateInput|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
