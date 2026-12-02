<?php

namespace Sunaoka\Aws\Structures\Context\CancelTask;

use Sunaoka\Aws\Structures\Response;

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
 * @property Shapes\TaskStatistics|null $statistics
 * @property Shapes\TaskInputConfigurationSummary $inputConfiguration
 * @property list<Shapes\TaskOutput>|null $outputs
 */
class CancelTaskResponse extends Response
{
}
