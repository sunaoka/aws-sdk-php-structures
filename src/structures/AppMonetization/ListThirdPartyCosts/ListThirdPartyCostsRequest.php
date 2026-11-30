<?php

namespace Sunaoka\Aws\Structures\AppMonetization\ListThirdPartyCosts;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListThirdPartyCostsRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
