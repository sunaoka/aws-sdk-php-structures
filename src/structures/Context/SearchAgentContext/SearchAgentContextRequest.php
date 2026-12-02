<?php

namespace Sunaoka\Aws\Structures\Context\SearchAgentContext;

use Sunaoka\Aws\Structures\Request;

/**
 * @property int<1, 50>|null $maxResults
 * @property string|null $nextToken
 * @property string $agentContextId
 * @property string $query
 * @property Shapes\SearchFilter|null $filter
 * @property 'KEYWORD'|'SEMANTIC'|'AUTO' $searchType
 */
class SearchAgentContextRequest extends Request
{
    /**
     * @param array{
     *     maxResults?: int<1, 50>|null,
     *     nextToken?: string|null,
     *     agentContextId: string,
     *     query: string,
     *     filter?: Shapes\SearchFilter|null,
     *     searchType: 'KEYWORD'|'SEMANTIC'|'AUTO'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
