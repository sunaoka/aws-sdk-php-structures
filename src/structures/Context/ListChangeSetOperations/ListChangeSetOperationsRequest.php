<?php

namespace Sunaoka\Aws\Structures\Context\ListChangeSetOperations;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $changeSetId
 * @property string $agentContextId
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListChangeSetOperationsRequest extends Request
{
    /**
     * @param array{
     *     changeSetId: string,
     *     agentContextId: string,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
