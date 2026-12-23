<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsWidgetContent;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $InstanceId
 * @property string $WidgetId
 * @property string|null $Presentation
 * @property Shapes\AnalyticsWidgetMetricConfiguration|null $MetricConfiguration
 * @property string|null $TemplateType
 * @property int<1, max>|null $TemplateVersion
 */
class UpdateAnalyticsWidgetContentRequest extends Request
{
    /**
     * @param array{
     *     InstanceId: string,
     *     WidgetId: string,
     *     Presentation?: string|null,
     *     MetricConfiguration?: Shapes\AnalyticsWidgetMetricConfiguration|null,
     *     TemplateType?: string|null,
     *     TemplateVersion?: int<1, max>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
