<?php

namespace Sunaoka\Aws\Structures\Context\UpdateChangeSet;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $changeSetId
 * @property string $agentContextId
 * @property int<1, max> $changeSetVersion
 * @property string|null $clientToken
 * @property list<Shapes\ChangeSetOperation> $operationsToRemove
 */
class UpdateChangeSetRequest extends Request
{
    /**
     * @param array{
     *     changeSetId: string,
     *     agentContextId: string,
     *     changeSetVersion: int<1, max>,
     *     clientToken?: string|null,
     *     operationsToRemove: list<Shapes\ChangeSetOperation>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
