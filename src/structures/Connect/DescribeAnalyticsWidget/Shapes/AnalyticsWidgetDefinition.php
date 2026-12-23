<?php

namespace Sunaoka\Aws\Structures\Connect\DescribeAnalyticsWidget\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Arn
 * @property string $Id
 * @property string $Name
 * @property string|null $Description
 * @property 'PUBLISHED'|'SAVED' $Status
 * @property 'CUSTOMER_MANAGED'|'AWS_MANAGED' $Type
 * @property string|null $Category
 * @property string $Presentation
 * @property AnalyticsWidgetMetricConfiguration $MetricConfiguration
 * @property \Aws\Api\DateTimeResult|null $CreatedTime
 * @property CreatedByInfo|null $CreatedUser
 * @property string|null $LastModifiedRegion
 * @property \Aws\Api\DateTimeResult|null $LastModifiedTime
 * @property CreatedByInfo|null $LastModifiedUser
 * @property string|null $TemplateType
 * @property int<1, max>|null $TemplateVersion
 * @property array<string, string>|null $Tags
 */
class AnalyticsWidgetDefinition extends Shape
{
    /**
     * @param array{
     *     Arn: string,
     *     Id: string,
     *     Name: string,
     *     Description?: string|null,
     *     Status: 'PUBLISHED'|'SAVED',
     *     Type: 'CUSTOMER_MANAGED'|'AWS_MANAGED',
     *     Category?: string|null,
     *     Presentation: string,
     *     MetricConfiguration: AnalyticsWidgetMetricConfiguration,
     *     CreatedTime?: \Aws\Api\DateTimeResult|null,
     *     CreatedUser?: CreatedByInfo|null,
     *     LastModifiedRegion?: string|null,
     *     LastModifiedTime?: \Aws\Api\DateTimeResult|null,
     *     LastModifiedUser?: CreatedByInfo|null,
     *     TemplateType?: string|null,
     *     TemplateVersion?: int<1, max>|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
