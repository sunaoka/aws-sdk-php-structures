<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieveStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $message
 * @property string|null $resourceId
 * @property 'agent-context'|'connection'|'curation-policy'|'evaluation'|'ontology'|'ontology-induction'|'resource-policy'|null $resourceType
 */
class ResourceNotFoundException extends Shape
{
    /**
     * @param array{
     *     message: string,
     *     resourceId?: string|null,
     *     resourceType?: 'agent-context'|'connection'|'curation-policy'|'evaluation'|'ontology'|'ontology-induction'|'resource-policy'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
