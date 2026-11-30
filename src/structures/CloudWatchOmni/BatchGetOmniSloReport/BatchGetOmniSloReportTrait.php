<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\BatchGetOmniSloReport;

trait BatchGetOmniSloReportTrait
{
    /**
     * @param BatchGetOmniSloReportRequest $args
     * @return BatchGetOmniSloReportResponse
     */
    public function batchGetOmniSloReport(BatchGetOmniSloReportRequest $args)
    {
        $result = parent::batchGetOmniSloReport($args->toArray());
        return new BatchGetOmniSloReportResponse($result->toArray());
    }
}
