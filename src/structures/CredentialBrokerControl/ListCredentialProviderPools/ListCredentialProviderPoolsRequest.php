<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\ListCredentialProviderPools;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $nameContains
 * @property string|null $nextToken
 * @property int<1, 20>|null $maxResults
 */
class ListCredentialProviderPoolsRequest extends Request
{
    /**
     * @param array{
     *     nameContains?: string|null,
     *     nextToken?: string|null,
     *     maxResults?: int<1, 20>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
