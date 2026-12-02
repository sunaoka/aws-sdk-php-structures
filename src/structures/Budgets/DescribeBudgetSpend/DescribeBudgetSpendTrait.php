<?php

namespace Sunaoka\Aws\Structures\Budgets\DescribeBudgetSpend;

trait DescribeBudgetSpendTrait
{
    /**
     * @param DescribeBudgetSpendRequest $args
     * @return DescribeBudgetSpendResponse
     */
    public function describeBudgetSpend(DescribeBudgetSpendRequest $args)
    {
        $result = parent::describeBudgetSpend($args->toArray());
        return new DescribeBudgetSpendResponse($result->toArray());
    }
}
