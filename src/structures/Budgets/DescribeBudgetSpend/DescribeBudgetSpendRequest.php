<?php

namespace Sunaoka\Aws\Structures\Budgets\DescribeBudgetSpend;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AccountId
 * @property string $BudgetName
 * @property list<Shapes\GroupDefinition>|null $GroupBy
 * @property Shapes\Expression|null $FilterExpression
 * @property int<1, 1000>|null $MaxResults
 * @property string|null $NextToken
 */
class DescribeBudgetSpendRequest extends Request
{
    /**
     * @param array{
     *     AccountId: string,
     *     BudgetName: string,
     *     GroupBy?: list<Shapes\GroupDefinition>|null,
     *     FilterExpression?: Shapes\Expression|null,
     *     MaxResults?: int<1, 1000>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
