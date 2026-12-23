<?php

namespace Sunaoka\Aws\Structures\Connect\CreateAnalyticsDashboard;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $InstanceId
 * @property string $Name
 * @property string|null $Description
 * @property 'PUBLISHED'|'SAVED' $Status
 * @property string|null $OwnerId
 * @property list<Shapes\AnalyticsDataSegment>|null $DataSegments
 * @property Shapes\AnalyticsFilterSearchCriteria|null $Filters
 * @property list<Shapes\AnalyticsFilterOption>|null $FilterOptions
 * @property string|null $TemplateType
 * @property int<1, max>|null $TemplateVersion
 * @property array<string, string>|null $Tags
 * @property list<Shapes\AnalyticsDashboardWidget>|null $Widgets
 * @property string|null $ClientToken
 */
class CreateAnalyticsDashboardRequest extends Request
{
    /**
     * @param array{
     *     InstanceId: string,
     *     Name: string,
     *     Description?: string|null,
     *     Status: 'PUBLISHED'|'SAVED',
     *     OwnerId?: string|null,
     *     DataSegments?: list<Shapes\AnalyticsDataSegment>|null,
     *     Filters?: Shapes\AnalyticsFilterSearchCriteria|null,
     *     FilterOptions?: list<Shapes\AnalyticsFilterOption>|null,
     *     TemplateType?: string|null,
     *     TemplateVersion?: int<1, max>|null,
     *     Tags?: array<string, string>|null,
     *     Widgets?: list<Shapes\AnalyticsDashboardWidget>|null,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
