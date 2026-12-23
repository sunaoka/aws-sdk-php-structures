<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $InstanceId
 * @property string $DashboardId
 * @property list<Shapes\AnalyticsDataSegment>|null $DataSegments
 * @property Shapes\AnalyticsFilterSearchCriteria|null $Filters
 * @property list<Shapes\AnalyticsFilterOption>|null $FilterOptions
 * @property string|null $TemplateType
 * @property int<1, max>|null $TemplateVersion
 * @property list<Shapes\AnalyticsDashboardWidget>|null $Widgets
 */
class UpdateAnalyticsDashboardContentRequest extends Request
{
    /**
     * @param array{
     *     InstanceId: string,
     *     DashboardId: string,
     *     DataSegments?: list<Shapes\AnalyticsDataSegment>|null,
     *     Filters?: Shapes\AnalyticsFilterSearchCriteria|null,
     *     FilterOptions?: list<Shapes\AnalyticsFilterOption>|null,
     *     TemplateType?: string|null,
     *     TemplateVersion?: int<1, max>|null,
     *     Widgets?: list<Shapes\AnalyticsDashboardWidget>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
