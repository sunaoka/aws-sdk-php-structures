<?php

namespace Sunaoka\Aws\Structures\NetworkManager\ListSSERegions;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $SseVendor
 * @property int<1, 500>|null $MaxResults
 * @property string|null $NextToken
 */
class ListSSERegionsRequest extends Request
{
    /**
     * @param array{
     *     SseVendor: string,
     *     MaxResults?: int<1, 500>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
