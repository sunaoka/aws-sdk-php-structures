<?php

namespace Sunaoka\Aws\Structures\Connect\SearchAnalyticsWidgets;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $InstanceId
 * @property string|null $NextToken
 * @property int<1, 100>|null $MaxResults
 * @property Shapes\AnalyticsWidgetSearchFilter|null $SearchFilter
 * @property Shapes\AnalyticsWidgetSearchCriteria|null $SearchCriteria
 */
class SearchAnalyticsWidgetsRequest extends Request
{
    /**
     * @param array{
     *     InstanceId: string,
     *     NextToken?: string|null,
     *     MaxResults?: int<1, 100>|null,
     *     SearchFilter?: Shapes\AnalyticsWidgetSearchFilter|null,
     *     SearchCriteria?: Shapes\AnalyticsWidgetSearchCriteria|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
