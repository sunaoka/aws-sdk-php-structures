<?php

namespace Sunaoka\Aws\Structures\AppMonetization\ListMetrics;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property 'DRAFT'|'PUBLISHED'|null $stage
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 * @property 'sandbox'|'live' $scope
 */
class ListMetricsRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     stage?: 'DRAFT'|'PUBLISHED'|null,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null,
     *     scope: 'sandbox'|'live'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
