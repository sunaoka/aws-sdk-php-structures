<?php

namespace Sunaoka\Aws\Structures\Budgets\DescribeBudgets;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AccountId
 * @property int<1, 1000>|null $MaxResults
 * @property string|null $NextToken
 * @property bool|null $ShowFilterExpression
 * @property list<'BlendedCost'|'UnblendedCost'|'AmortizedCost'|'NetUnblendedCost'|'NetAmortizedCost'|'UsageQuantity'|'NormalizedUsageAmount'|'Hours'|'PublicOnDemandCost'|'EstimatedContractedCost'>|null $Metrics
 */
class DescribeBudgetsRequest extends Request
{
    /**
     * @param array{
     *     AccountId: string,
     *     MaxResults?: int<1, 1000>|null,
     *     NextToken?: string|null,
     *     ShowFilterExpression?: bool|null,
     *     Metrics?: list<'BlendedCost'|'UnblendedCost'|'AmortizedCost'|'NetUnblendedCost'|'NetAmortizedCost'|'UsageQuantity'|'NormalizedUsageAmount'|'Hours'|'PublicOnDemandCost'|'EstimatedContractedCost'>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
