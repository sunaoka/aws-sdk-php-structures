<?php

namespace Sunaoka\Aws\Structures\CODA\ListLinkedAccounts;

use Sunaoka\Aws\Structures\Request;

/**
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 * @property list<Shapes\StringFilter>|null $DisplayName
 */
class ListLinkedAccountsRequest extends Request
{
    /**
     * @param array{
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null,
     *     DisplayName?: list<Shapes\StringFilter>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
