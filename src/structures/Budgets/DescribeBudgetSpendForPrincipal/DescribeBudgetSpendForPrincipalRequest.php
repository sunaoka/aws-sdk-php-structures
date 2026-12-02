<?php

namespace Sunaoka\Aws\Structures\Budgets\DescribeBudgetSpendForPrincipal;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AccountId
 * @property Shapes\SpendPrincipal $Principal
 * @property int<1, 1000>|null $MaxResults
 * @property string|null $NextToken
 */
class DescribeBudgetSpendForPrincipalRequest extends Request
{
    /**
     * @param array{
     *     AccountId: string,
     *     Principal: Shapes\SpendPrincipal,
     *     MaxResults?: int<1, 1000>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
