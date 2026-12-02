<?php

namespace Sunaoka\Aws\Structures\Context\ListCurationProposals\Shapes;

use Sunaoka\Aws\Structures\Shape;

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
 * @property StatusReason|null $statusReason
 * @property string $id
 */
class CurationProposalSummary extends Shape
{
    /**
     * @param array{
     *     changeSetId: string,
     *     title?: string|null,
     *     generatedBy?: 'DATA_SOURCE_EXTRACTION'|'DATA_SOURCE_INGESTION'|'ENTITY_RESOLUTION'|'ONTOLOGY_GROUNDING'|'TRACE_ANALYSIS'|'IMPORT_DATA_DICTIONARY_TASK'|'IMPORT_VERIFIED_QUERIES_TASK'|'IMPORT_ONTOLOGY_TASK'|'DIRECT_MODIFICATION'|null,
     *     revisionId: string,
     *     status: 'PENDING_REVIEW'|'APPROVED'|'REJECTED'|'SUPERSEDED'|'FAILED'|'PUBLISHING'|'ARCHIVED',
     *     statusReasonCode?: 'REQUEST_EXPIRED'|'CONNECTION_REMOVED'|null,
     *     accessControl?: 'ACL_RESTRICTED'|'NO_ACL'|null,
     *     agentContextId: string,
     *     expiresAt?: \Aws\Api\DateTimeResult|null,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult,
     *     statusReason?: StatusReason|null,
     *     id: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
