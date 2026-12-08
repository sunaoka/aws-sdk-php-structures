<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\ListBusinessPlanHistory;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 * @property string $PlanIdentifier
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 * @property 'PLAN'|'ITEM'|null $Scope
 * @property string|null $PlanItemId
 * @property 'GOAL'|'KPI'|'INITIATIVE'|'ACTIVITY'|'PARTNERSHIP_GOAL'|'STRATEGIC_GOAL'|null $Type
 */
class ListBusinessPlanHistoryRequest extends Request
{
    /**
     * @param array{
     *     Catalog: string,
     *     PlanIdentifier: string,
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null,
     *     Scope?: 'PLAN'|'ITEM'|null,
     *     PlanItemId?: string|null,
     *     Type?: 'GOAL'|'KPI'|'INITIATIVE'|'ACTIVITY'|'PARTNERSHIP_GOAL'|'STRATEGIC_GOAL'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
