<?php

namespace Sunaoka\Aws\Structures\Context\GetChangeSet;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $changeSetId
 * @property string $agentContextId
 */
class GetChangeSetRequest extends Request
{
    /**
     * @param array{
     *     changeSetId: string,
     *     agentContextId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
