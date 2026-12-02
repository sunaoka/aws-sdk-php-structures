<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieveStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $nodeId
 * @property EdgeIdentifier|null $edgeId
 * @property string|null $documentId
 * @property 'NODE'|'EDGE'|'DOCUMENT' $entityType
 * @property string|null $summary
 * @property RetrievedContextContent|null $content
 * @property array<string, AnyValue>|null $properties
 */
class RetrievedContext extends Shape
{
    /**
     * @param array{
     *     nodeId?: string|null,
     *     edgeId?: EdgeIdentifier|null,
     *     documentId?: string|null,
     *     entityType: 'NODE'|'EDGE'|'DOCUMENT',
     *     summary?: string|null,
     *     content?: RetrievedContextContent|null,
     *     properties?: array<string, AnyValue>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
