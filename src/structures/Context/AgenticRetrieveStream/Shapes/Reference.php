<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieveStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $nodeId
 * @property EdgeIdentifier|null $edgeId
 * @property string|null $documentId
 */
class Reference extends Shape
{
    /**
     * @param array{
     *     nodeId?: string|null,
     *     edgeId?: EdgeIdentifier|null,
     *     documentId?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
