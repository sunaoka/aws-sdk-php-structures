<?php

namespace Sunaoka\Aws\Structures\Context\ListTasks\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property string $arn
 * @property string $agentContextId
 * @property 'IMPORT_DATA_DICTIONARY'|'IMPORT_VERIFIED_QUERIES'|'IMPORT_ONTOLOGY' $type
 * @property 'PENDING'|'IN_PROGRESS'|'COMPLETED'|'FAILED'|'CANCELLING'|'CANCELLED' $status
 * @property string|null $description
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property 'GRAPH_NOT_ACTIVE'|'ONTOLOGY_INVALID'|'ONTOLOGY_IMPORT_UNAVAILABLE'|'ONTOLOGY_ALREADY_IMPORTED'|null $statusReasonCode
 * @property string|null $statusMessage
 * @property TaskStatistics|null $statistics
 */
class TaskSummary extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     arn: string,
     *     agentContextId: string,
     *     type: 'IMPORT_DATA_DICTIONARY'|'IMPORT_VERIFIED_QUERIES'|'IMPORT_ONTOLOGY',
     *     status: 'PENDING'|'IN_PROGRESS'|'COMPLETED'|'FAILED'|'CANCELLING'|'CANCELLED',
     *     description?: string|null,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult,
     *     statusReasonCode?: 'GRAPH_NOT_ACTIVE'|'ONTOLOGY_INVALID'|'ONTOLOGY_IMPORT_UNAVAILABLE'|'ONTOLOGY_ALREADY_IMPORTED'|null,
     *     statusMessage?: string|null,
     *     statistics?: TaskStatistics|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
