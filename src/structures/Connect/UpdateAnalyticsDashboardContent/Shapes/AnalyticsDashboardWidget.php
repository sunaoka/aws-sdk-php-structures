<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Id
 * @property string|null $Name
 * @property string|null $Description
 * @property string|null $Presentation
 * @property list<AnalyticsFilterOption>|null $FilterOptions
 * @property AnalyticsDashboardMetricConfiguration|null $MetricConfiguration
 * @property string|null $TemplateType
 * @property int<1, max>|null $TemplateVersion
 * @property string|null $RefId
 * @property string|null $Overrides
 */
class AnalyticsDashboardWidget extends Shape
{
    /**
     * @param array{
     *     Id?: string|null,
     *     Name?: string|null,
     *     Description?: string|null,
     *     Presentation?: string|null,
     *     FilterOptions?: list<AnalyticsFilterOption>|null,
     *     MetricConfiguration?: AnalyticsDashboardMetricConfiguration|null,
     *     TemplateType?: string|null,
     *     TemplateVersion?: int<1, max>|null,
     *     RefId?: string|null,
     *     Overrides?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
