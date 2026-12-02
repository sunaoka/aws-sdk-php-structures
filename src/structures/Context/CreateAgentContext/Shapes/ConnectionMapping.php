<?php

namespace Sunaoka\Aws\Structures\Context\CreateAgentContext\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $connectionId
 * @property list<OntologyMapping> $ontologyMappings
 * @property DataFilter|null $dataFilter
 * @property string|null $extractionDepth
 * @property list<PathSegment>|null $pathSegments
 * @property 'GLUE_DATA_CATALOG'|'BEDROCK_KNOWLEDGE_BASE'|'DATABRICKS'|'SNOWFLAKE'|null $type
 */
class ConnectionMapping extends Shape
{
    /**
     * @param array{
     *     connectionId: string,
     *     ontologyMappings: list<OntologyMapping>,
     *     dataFilter?: DataFilter|null,
     *     extractionDepth?: string|null,
     *     pathSegments?: list<PathSegment>|null,
     *     type?: 'GLUE_DATA_CATALOG'|'BEDROCK_KNOWLEDGE_BASE'|'DATABRICKS'|'SNOWFLAKE'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
