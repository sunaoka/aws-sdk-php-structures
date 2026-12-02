<?php

namespace Sunaoka\Aws\Structures\Context\ListConnections\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property string|null $arn
 * @property string|null $name
 * @property 'GLUE_DATA_CATALOG'|'BEDROCK_KNOWLEDGE_BASE'|'DATABRICKS'|'SNOWFLAKE'|null $type
 * @property 'CREATING'|'ACTIVE'|'UPDATING'|'DELETING'|'FAILED'|null $status
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 * @property DataSourceReference|null $dataSource
 * @property DataSourceScope|null $scope
 */
class ConnectionSummary extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     arn?: string|null,
     *     name?: string|null,
     *     type?: 'GLUE_DATA_CATALOG'|'BEDROCK_KNOWLEDGE_BASE'|'DATABRICKS'|'SNOWFLAKE'|null,
     *     status?: 'CREATING'|'ACTIVE'|'UPDATING'|'DELETING'|'FAILED'|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     updatedAt?: \Aws\Api\DateTimeResult|null,
     *     dataSource?: DataSourceReference|null,
     *     scope?: DataSourceScope|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
