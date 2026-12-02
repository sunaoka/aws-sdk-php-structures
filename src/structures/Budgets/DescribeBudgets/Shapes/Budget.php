<?php

namespace Sunaoka\Aws\Structures\Budgets\DescribeBudgets\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $BudgetName
 * @property Spend|null $BudgetLimit
 * @property list<BudgetLimitDimension>|null $BudgetLimitDimensions
 * @property list<'IDENTITY_CENTER_USER'|'IAM_PRINCIPAL'>|null $SpendAttributions
 * @property array<string, Spend>|null $PlannedBudgetLimits
 * @property array<string, list<string>>|null $CostFilters
 * @property CostTypes|null $CostTypes
 * @property 'DAILY'|'WEEKLY'|'MONTHLY'|'QUARTERLY'|'ANNUALLY'|'CUSTOM' $TimeUnit
 * @property TimePeriod|null $TimePeriod
 * @property CalculatedSpend|null $CalculatedSpend
 * @property 'USAGE'|'COST'|'RI_UTILIZATION'|'RI_COVERAGE'|'SAVINGS_PLANS_UTILIZATION'|'SAVINGS_PLANS_COVERAGE' $BudgetType
 * @property \Aws\Api\DateTimeResult|null $LastUpdatedTime
 * @property AutoAdjustData|null $AutoAdjustData
 * @property Expression|null $FilterExpression
 * @property list<'BlendedCost'|'UnblendedCost'|'AmortizedCost'|'NetUnblendedCost'|'NetAmortizedCost'|'UsageQuantity'|'NormalizedUsageAmount'|'Hours'|'PublicOnDemandCost'|'EstimatedContractedCost'>|null $Metrics
 * @property string|null $BillingViewArn
 * @property HealthStatus|null $HealthStatus
 * @property SpendSummary|null $SpendSummary
 */
class Budget extends Shape
{
    /**
     * @param array{
     *     BudgetName: string,
     *     BudgetLimit?: Spend|null,
     *     BudgetLimitDimensions?: list<BudgetLimitDimension>|null,
     *     SpendAttributions?: list<'IDENTITY_CENTER_USER'|'IAM_PRINCIPAL'>|null,
     *     PlannedBudgetLimits?: array<string, Spend>|null,
     *     CostFilters?: array<string, list<string>>|null,
     *     CostTypes?: CostTypes|null,
     *     TimeUnit: 'DAILY'|'WEEKLY'|'MONTHLY'|'QUARTERLY'|'ANNUALLY'|'CUSTOM',
     *     TimePeriod?: TimePeriod|null,
     *     CalculatedSpend?: CalculatedSpend|null,
     *     BudgetType: 'USAGE'|'COST'|'RI_UTILIZATION'|'RI_COVERAGE'|'SAVINGS_PLANS_UTILIZATION'|'SAVINGS_PLANS_COVERAGE',
     *     LastUpdatedTime?: \Aws\Api\DateTimeResult|null,
     *     AutoAdjustData?: AutoAdjustData|null,
     *     FilterExpression?: Expression|null,
     *     Metrics?: list<'BlendedCost'|'UnblendedCost'|'AmortizedCost'|'NetUnblendedCost'|'NetAmortizedCost'|'UsageQuantity'|'NormalizedUsageAmount'|'Hours'|'PublicOnDemandCost'|'EstimatedContractedCost'>|null,
     *     BillingViewArn?: string|null,
     *     HealthStatus?: HealthStatus|null,
     *     SpendSummary?: SpendSummary|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
