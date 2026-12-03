<?php

namespace Sunaoka\Aws\Structures\DevOpsAgent\UpdateAssociation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $targetAgentSpaceArn
 * @property 'lead'|'member'|'dependency'|'consumer' $relationshipType
 * @property string|null $targetAgentSpaceName
 * @property string|null $targetAgentSpaceDescription
 */
class AgentSpaceConfiguration extends Shape
{
    /**
     * @param array{
     *     targetAgentSpaceArn: string,
     *     relationshipType: 'lead'|'member'|'dependency'|'consumer',
     *     targetAgentSpaceName?: string|null,
     *     targetAgentSpaceDescription?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
