<?php

namespace Sunaoka\Aws\Structures\Context\ListAgentContexts\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property string|null $arn
 * @property string|null $name
 * @property string|null $description
 * @property 'CREATING'|'ACTIVE'|'UPDATING'|'DELETING'|'FAILED'|null $status
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property WorkforceSignInConfig|null $workforceSignInConfig
 */
class AgentContextSummary extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     arn?: string|null,
     *     name?: string|null,
     *     description?: string|null,
     *     status?: 'CREATING'|'ACTIVE'|'UPDATING'|'DELETING'|'FAILED'|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     updatedAt: \Aws\Api\DateTimeResult,
     *     workforceSignInConfig?: WorkforceSignInConfig|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
