<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\ListUsageLimits;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'POOL'|'GROUP'|'USER'|null $scope
 * @property string|null $scopeId
 * @property 'CREDIT'|null $resourceType
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListUsageLimitsRequest extends Request
{
    /**
     * @param array{
     *     scope?: 'POOL'|'GROUP'|'USER'|null,
     *     scopeId?: string|null,
     *     resourceType?: 'CREDIT'|null,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
