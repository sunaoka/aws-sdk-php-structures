<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\ListBusinessPlanHistory\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property 'PLAN'|'ITEM' $Scope
 * @property 'CREATE'|'UPDATE'|'DELETE' $Action
 * @property string $PlanId
 * @property string $PlanArn
 * @property string|null $PlanItemId
 * @property string $Catalog
 * @property 'GOAL'|'KPI'|'INITIATIVE'|'ACTIVITY'|'PARTNERSHIP_GOAL'|'STRATEGIC_GOAL'|null $Type
 * @property 'PARTNER'|'AWS' $ChangedBy
 * @property \Aws\Api\DateTimeResult $ChangedAt
 * @property list<BusinessPlanHistoryAttributeChange> $Changes
 */
class BusinessPlanHistoryEntry extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Scope: 'PLAN'|'ITEM',
     *     Action: 'CREATE'|'UPDATE'|'DELETE',
     *     PlanId: string,
     *     PlanArn: string,
     *     PlanItemId?: string|null,
     *     Catalog: string,
     *     Type?: 'GOAL'|'KPI'|'INITIATIVE'|'ACTIVITY'|'PARTNERSHIP_GOAL'|'STRATEGIC_GOAL'|null,
     *     ChangedBy: 'PARTNER'|'AWS',
     *     ChangedAt: \Aws\Api\DateTimeResult,
     *     Changes: list<BusinessPlanHistoryAttributeChange>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
