<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\ListIngestionStreams\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $IngestionStreamId
 * @property string|null $Arn
 * @property string|null $IngestionStreamName
 * @property string|null $IndexName
 * @property 'CREATING'|'ACTIVE'|'DELETING'|'DELETED'|'CREATE_FAILED'|'DELETE_FAILED'|null $Status
 * @property \Aws\Api\DateTimeResult|null $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class IngestionStreamSummary extends Shape
{
    /**
     * @param array{
     *     IngestionStreamId?: string|null,
     *     Arn?: string|null,
     *     IngestionStreamName?: string|null,
     *     IndexName?: string|null,
     *     Status?: 'CREATING'|'ACTIVE'|'DELETING'|'DELETED'|'CREATE_FAILED'|'DELETE_FAILED'|null,
     *     CreatedAt?: \Aws\Api\DateTimeResult|null,
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
