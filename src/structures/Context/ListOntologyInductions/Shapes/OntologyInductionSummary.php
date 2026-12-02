<?php

namespace Sunaoka\Aws\Structures\Context\ListOntologyInductions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property string $arn
 * @property string|null $ontologyName
 * @property string|null $ontologyDescription
 * @property string|null $ontologyId
 * @property string|null $ontologyArn
 * @property 'INDUCING'|'DRAFT'|'FAILED'|'CANCELLED' $status
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class OntologyInductionSummary extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     arn: string,
     *     ontologyName?: string|null,
     *     ontologyDescription?: string|null,
     *     ontologyId?: string|null,
     *     ontologyArn?: string|null,
     *     status: 'INDUCING'|'DRAFT'|'FAILED'|'CANCELLED',
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
