<?php

namespace Sunaoka\Aws\Structures\Context\ListOntologies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property string $arn
 * @property string|null $name
 * @property string|null $description
 * @property 'DRAFT'|'PUBLISHED' $status
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property string|null $ontologyInductionId
 * @property string|null $defaultVersion
 * @property \Aws\Api\DateTimeResult|null $publishedAt
 * @property int|null $nodeTypeCount
 * @property int|null $edgeTypeCount
 */
class OntologySummary extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     arn: string,
     *     name?: string|null,
     *     description?: string|null,
     *     status: 'DRAFT'|'PUBLISHED',
     *     updatedAt: \Aws\Api\DateTimeResult,
     *     ontologyInductionId?: string|null,
     *     defaultVersion?: string|null,
     *     publishedAt?: \Aws\Api\DateTimeResult|null,
     *     nodeTypeCount?: int|null,
     *     edgeTypeCount?: int|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
