<?php

namespace Sunaoka\Aws\Structures\Budgets\DescribeBudgetSpendForPrincipal;

trait DescribeBudgetSpendForPrincipalTrait
{
    /**
     * @param DescribeBudgetSpendForPrincipalRequest $args
     * @return DescribeBudgetSpendForPrincipalResponse
     */
    public function describeBudgetSpendForPrincipal(DescribeBudgetSpendForPrincipalRequest $args)
    {
        $result = parent::describeBudgetSpendForPrincipal($args->toArray());
        return new DescribeBudgetSpendForPrincipalResponse($result->toArray());
    }
}
