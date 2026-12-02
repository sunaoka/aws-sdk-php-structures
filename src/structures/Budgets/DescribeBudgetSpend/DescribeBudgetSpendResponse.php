<?php

namespace Sunaoka\Aws\Structures\Budgets\DescribeBudgetSpend;

use Sunaoka\Aws\Structures\Response;

/**
 * @property Shapes\Spend|null $BudgetLimit
 * @property list<Shapes\BudgetLimitDimension>|null $BudgetLimitDimensions
 * @property list<Shapes\GroupDefinition>|null $GroupDefinitions
 * @property list<Shapes\SpendGroup>|null $SpendByGroup
 * @property Shapes\TimePeriod|null $TimePeriod
 * @property \Aws\Api\DateTimeResult|null $LastUpdatedTime
 * @property string|null $NextToken
 */
class DescribeBudgetSpendResponse extends Response
{
}
