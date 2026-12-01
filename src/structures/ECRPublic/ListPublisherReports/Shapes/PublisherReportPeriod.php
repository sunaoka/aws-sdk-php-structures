<?php

namespace Sunaoka\Aws\Structures\ECRPublic\ListPublisherReports\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $startDate
 * @property string $endDate
 */
class PublisherReportPeriod extends Shape
{
    /**
     * @param array{
     *     startDate: string,
     *     endDate: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
