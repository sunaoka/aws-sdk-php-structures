<?php

namespace Sunaoka\Aws\Structures\Context\CreateConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'GLUE_DATA_CATALOG'|'BEDROCK_KNOWLEDGE_BASE'|'DATABRICKS'|'SNOWFLAKE' $type
 * @property DataSourceLocation $location
 */
class DataSourceReference extends Shape
{
    /**
     * @param array{
     *     type: 'GLUE_DATA_CATALOG'|'BEDROCK_KNOWLEDGE_BASE'|'DATABRICKS'|'SNOWFLAKE',
     *     location: DataSourceLocation
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
