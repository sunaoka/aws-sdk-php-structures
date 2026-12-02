<?php

namespace Sunaoka\Aws\Structures\Context\GetChangeSet;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $agentContextId
 * @property 'DRAFT'|'PENDING'|'AUTHORIZED'|'SUPPRESSED'|'PUBLISHED'|'FAILED' $status
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property 'ACL_RESTRICTED'|'NO_ACL'|null $accessControl
 * @property 'DATA_SOURCE_EXTRACTION'|'DATA_SOURCE_INGESTION'|'ENTITY_RESOLUTION'|'ONTOLOGY_GROUNDING'|'TRACE_ANALYSIS'|'IMPORT_DATA_DICTIONARY_TASK'|'IMPORT_VERIFIED_QUERIES_TASK'|'IMPORT_ONTOLOGY_TASK'|'DIRECT_MODIFICATION'|null $generatedBy
 * @property Shapes\StatusReason|null $statusReason
 * @property string $id
 * @property int<1, max> $changeSetVersion
 * @property string|null $connectionArn
 */
class GetChangeSetResponse extends Response
{
}
