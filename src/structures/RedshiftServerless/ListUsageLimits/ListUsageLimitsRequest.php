<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\ListUsageLimits;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $resourceArn
 * @property 'serverless-compute'|'cross-region-datasharing'|null $usageType
 * @property string|null $nextToken
 * @property int<1, 100>|null $maxResults
 */
class ListUsageLimitsRequest extends Request
{
    /**
     * @param array{
     *     resourceArn?: string|null,
     *     usageType?: 'serverless-compute'|'cross-region-datasharing'|null,
     *     nextToken?: string|null,
     *     maxResults?: int<1, 100>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
