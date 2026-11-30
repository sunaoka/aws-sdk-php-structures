<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppUsageSummary\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $key
 * @property string|null $metricName
 * @property int $usage
 */
class UsageGroup extends Shape
{
    /**
     * @param array{
     *     key: string,
     *     metricName?: string|null,
     *     usage: int
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
