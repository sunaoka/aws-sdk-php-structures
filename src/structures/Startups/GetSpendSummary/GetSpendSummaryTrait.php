<?php

namespace Sunaoka\Aws\Structures\Startups\GetSpendSummary;

trait GetSpendSummaryTrait
{
    /**
     * @return GetSpendSummaryResponse
     */
    public function getSpendSummary()
    {
        $result = parent::getSpendSummary();
        return new GetSpendSummaryResponse($result->toArray());
    }
}
