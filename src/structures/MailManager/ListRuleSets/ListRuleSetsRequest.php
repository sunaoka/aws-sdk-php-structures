<?php

namespace Sunaoka\Aws\Structures\MailManager\ListRuleSets;

use Sunaoka\Aws\Structures\Request;

/**
 * @property array<'CONTAINS_ACTION_TYPE', string>|null $Filter
 * @property string|null $NextToken
 * @property int<1, 50>|null $PageSize
 */
class ListRuleSetsRequest extends Request
{
    /**
     * @param array{
     *     Filter?: array<'CONTAINS_ACTION_TYPE', string>|null,
     *     NextToken?: string|null,
     *     PageSize?: int<1, 50>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
