<?php

namespace Sunaoka\Aws\Structures\Connect\DescribeAnalyticsDashboard\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Arn
 * @property string $Id
 * @property string $Name
 * @property string|null $Description
 * @property 'PUBLISHED'|'SAVED' $Status
 * @property string|null $OwnerId
 * @property 'CUSTOMER_MANAGED'|'AWS_MANAGED' $Type
 * @property string|null $TemplateType
 * @property int<1, max>|null $TemplateVersion
 * @property list<AnalyticsDataSegment> $DataSegments
 * @property list<AnalyticsFilterOption>|null $FilterOptions
 * @property AnalyticsFilterSearchCriteria|null $Filters
 * @property list<AnalyticsDashboardWidget> $Widgets
 * @property \Aws\Api\DateTimeResult|null $CreatedTime
 * @property CreatedByInfo|null $CreatedUser
 * @property string|null $LastModifiedRegion
 * @property \Aws\Api\DateTimeResult|null $LastModifiedTime
 * @property CreatedByInfo|null $LastModifiedUser
 * @property array<string, string>|null $Tags
 */
class AnalyticsDashboardDefinition extends Shape
{
    /**
     * @param array{
     *     Arn: string,
     *     Id: string,
     *     Name: string,
     *     Description?: string|null,
     *     Status: 'PUBLISHED'|'SAVED',
     *     OwnerId?: string|null,
     *     Type: 'CUSTOMER_MANAGED'|'AWS_MANAGED',
     *     TemplateType?: string|null,
     *     TemplateVersion?: int<1, max>|null,
     *     DataSegments: list<AnalyticsDataSegment>,
     *     FilterOptions?: list<AnalyticsFilterOption>|null,
     *     Filters?: AnalyticsFilterSearchCriteria|null,
     *     Widgets: list<AnalyticsDashboardWidget>,
     *     CreatedTime?: \Aws\Api\DateTimeResult|null,
     *     CreatedUser?: CreatedByInfo|null,
     *     LastModifiedRegion?: string|null,
     *     LastModifiedTime?: \Aws\Api\DateTimeResult|null,
     *     LastModifiedUser?: CreatedByInfo|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
