<?php

namespace Sunaoka\Aws\Structures\Connect\ListAnalyticsDashboards\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Arn
 * @property string $Id
 * @property string $Name
 * @property 'PUBLISHED'|'SAVED' $Status
 * @property 'CUSTOMER_MANAGED'|'AWS_MANAGED' $Type
 * @property string|null $LastModifiedRegion
 * @property \Aws\Api\DateTimeResult|null $LastModifiedTime
 */
class AnalyticsDashboardSummary extends Shape
{
    /**
     * @param array{
     *     Arn: string,
     *     Id: string,
     *     Name: string,
     *     Status: 'PUBLISHED'|'SAVED',
     *     Type: 'CUSTOMER_MANAGED'|'AWS_MANAGED',
     *     LastModifiedRegion?: string|null,
     *     LastModifiedTime?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
