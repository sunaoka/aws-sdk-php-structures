<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAnalytics\ListDataSubscriptions;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $catalog
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListDataSubscriptionsRequest extends Request
{
    /**
     * @param array{
     *     catalog: string,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
