<?php

namespace Sunaoka\Aws\Structures\AppMonetization\ArchiveMetric;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $metricId
 */
class ArchiveMetricRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     metricId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
