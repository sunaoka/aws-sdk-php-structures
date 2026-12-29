<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\ListCreditPurchases;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'ACTIVE'|'CANCELLED'|null $status
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListCreditPurchasesRequest extends Request
{
    /**
     * @param array{
     *     status?: 'ACTIVE'|'CANCELLED'|null,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
