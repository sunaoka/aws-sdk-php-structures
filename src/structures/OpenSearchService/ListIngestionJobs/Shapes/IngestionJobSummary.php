<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\ListIngestionJobs\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $IngestionJobId
 * @property string|null $Arn
 * @property string|null $IngestionJobName
 * @property string|null $IndexName
 * @property 'CREATING'|'ACTIVE'|'COMPLETED'|'CANCELLING'|'CANCELLED'|'FAILED'|'CREATE_FAILED'|'CANCEL_FAILED'|null $Status
 * @property \Aws\Api\DateTimeResult|null $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class IngestionJobSummary extends Shape
{
    /**
     * @param array{
     *     IngestionJobId?: string|null,
     *     Arn?: string|null,
     *     IngestionJobName?: string|null,
     *     IndexName?: string|null,
     *     Status?: 'CREATING'|'ACTIVE'|'COMPLETED'|'CANCELLING'|'CANCELLED'|'FAILED'|'CREATE_FAILED'|'CANCEL_FAILED'|null,
     *     CreatedAt?: \Aws\Api\DateTimeResult|null,
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
