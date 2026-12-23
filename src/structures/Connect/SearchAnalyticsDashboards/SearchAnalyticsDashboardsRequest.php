<?php

namespace Sunaoka\Aws\Structures\Connect\SearchAnalyticsDashboards;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $InstanceId
 * @property string|null $NextToken
 * @property int<1, 100>|null $MaxResults
 * @property Shapes\AnalyticsDashboardSearchFilter|null $SearchFilter
 * @property Shapes\AnalyticsDashboardSearchCriteria|null $SearchCriteria
 */
class SearchAnalyticsDashboardsRequest extends Request
{
    /**
     * @param array{
     *     InstanceId: string,
     *     NextToken?: string|null,
     *     MaxResults?: int<1, 100>|null,
     *     SearchFilter?: Shapes\AnalyticsDashboardSearchFilter|null,
     *     SearchCriteria?: Shapes\AnalyticsDashboardSearchCriteria|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
