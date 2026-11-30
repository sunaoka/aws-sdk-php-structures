<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListAgenticContexts;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'STEERING'|'SKILL'|'WORKFLOW'|null $ContextType
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 */
class ListAgenticContextsRequest extends Request
{
    /**
     * @param array{
     *     ContextType?: 'STEERING'|'SKILL'|'WORKFLOW'|null,
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
