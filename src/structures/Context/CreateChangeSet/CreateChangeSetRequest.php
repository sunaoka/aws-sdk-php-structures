<?php

namespace Sunaoka\Aws\Structures\Context\CreateChangeSet;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $clientToken
 * @property Shapes\AccessControlConfig|null $accessControlConfig
 * @property string $agentContextId
 * @property list<Shapes\ChangeSetOperation> $operations
 */
class CreateChangeSetRequest extends Request
{
    /**
     * @param array{
     *     clientToken?: string|null,
     *     accessControlConfig?: Shapes\AccessControlConfig|null,
     *     agentContextId: string,
     *     operations: list<Shapes\ChangeSetOperation>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
