<?php

namespace Sunaoka\Aws\Structures\Context\RejectCurationProposal;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $changeSetId
 * @property string|null $title
 * @property 'DATA_SOURCE_EXTRACTION'|'DATA_SOURCE_INGESTION'|'ENTITY_RESOLUTION'|'ONTOLOGY_GROUNDING'|'TRACE_ANALYSIS'|'IMPORT_DATA_DICTIONARY_TASK'|'IMPORT_VERIFIED_QUERIES_TASK'|'IMPORT_ONTOLOGY_TASK'|'DIRECT_MODIFICATION'|null $generatedBy
 * @property string $revisionId
 * @property 'PENDING_REVIEW'|'APPROVED'|'REJECTED'|'SUPERSEDED'|'FAILED'|'PUBLISHING'|'ARCHIVED' $status
 * @property 'REQUEST_EXPIRED'|'CONNECTION_REMOVED'|null $statusReasonCode
 * @property 'ACL_RESTRICTED'|'NO_ACL'|null $accessControl
 * @property string $agentContextId
 * @property \Aws\Api\DateTimeResult|null $expiresAt
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property Shapes\StatusReason|null $statusReason
 * @property string $id
 * @property list<Shapes\TriggeringPolicy>|null $triggeringPolicies
 */
class RejectCurationProposalResponse extends Response
{
}
