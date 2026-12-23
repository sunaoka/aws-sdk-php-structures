<?php

namespace Sunaoka\Aws\Structures\Connect\CreateAnalyticsWidget;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $InstanceId
 * @property string $Name
 * @property string|null $Description
 * @property 'PUBLISHED'|'SAVED' $Status
 * @property string $Presentation
 * @property Shapes\AnalyticsWidgetMetricConfiguration $MetricConfiguration
 * @property array<string, string>|null $Tags
 * @property string|null $TemplateType
 * @property int<1, max>|null $TemplateVersion
 * @property string|null $ClientToken
 */
class CreateAnalyticsWidgetRequest extends Request
{
    /**
     * @param array{
     *     InstanceId: string,
     *     Name: string,
     *     Description?: string|null,
     *     Status: 'PUBLISHED'|'SAVED',
     *     Presentation: string,
     *     MetricConfiguration: Shapes\AnalyticsWidgetMetricConfiguration,
     *     Tags?: array<string, string>|null,
     *     TemplateType?: string|null,
     *     TemplateVersion?: int<1, max>|null,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
