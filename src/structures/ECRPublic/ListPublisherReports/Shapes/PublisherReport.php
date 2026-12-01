<?php

namespace Sunaoka\Aws\Structures\ECRPublic\ListPublisherReports\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $reportId
 * @property 'SUMMARY'|'TRENDS' $reportType
 * @property 'WEEKLY'|'MONTHLY' $granularity
 * @property PublisherReportPeriod $period
 * @property int $sizeInBytes
 * @property \Aws\Api\DateTimeResult $createdAt
 */
class PublisherReport extends Shape
{
    /**
     * @param array{
     *     reportId: string,
     *     reportType: 'SUMMARY'|'TRENDS',
     *     granularity: 'WEEKLY'|'MONTHLY',
     *     period: PublisherReportPeriod,
     *     sizeInBytes: int,
     *     createdAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
