<?php

namespace Sunaoka\Aws\Structures\AppMonetization\ListSubscriptions;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 * @property 'sandbox'|'live' $scope
 */
class ListSubscriptionsRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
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
