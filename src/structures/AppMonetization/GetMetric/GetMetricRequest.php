<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetMetric;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $metricId
 * @property 'DRAFT'|'PUBLISHED'|null $stage
 * @property 'sandbox'|'live' $scope
 */
class GetMetricRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     metricId: string,
     *     stage?: 'DRAFT'|'PUBLISHED'|null,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
