<?php

namespace Sunaoka\Aws\Structures\Context\ListChangeSets;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentContextId
 * @property 'DRAFT'|'PENDING'|'AUTHORIZED'|'SUPPRESSED'|'PUBLISHED'|'FAILED' $status
 * @property 'ACL_RESTRICTED'|'NO_ACL'|null $accessControl
 * @property 'DATA_SOURCE_EXTRACTION'|'DATA_SOURCE_INGESTION'|'ENTITY_RESOLUTION'|'ONTOLOGY_GROUNDING'|'TRACE_ANALYSIS'|'IMPORT_DATA_DICTIONARY_TASK'|'IMPORT_VERIFIED_QUERIES_TASK'|'IMPORT_ONTOLOGY_TASK'|'DIRECT_MODIFICATION'|null $generatedBy
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListChangeSetsRequest extends Request
{
    /**
     * @param array{
     *     agentContextId: string,
     *     status: 'DRAFT'|'PENDING'|'AUTHORIZED'|'SUPPRESSED'|'PUBLISHED'|'FAILED',
     *     accessControl?: 'ACL_RESTRICTED'|'NO_ACL'|null,
     *     generatedBy?: 'DATA_SOURCE_EXTRACTION'|'DATA_SOURCE_INGESTION'|'ENTITY_RESOLUTION'|'ONTOLOGY_GROUNDING'|'TRACE_ANALYSIS'|'IMPORT_DATA_DICTIONARY_TASK'|'IMPORT_VERIFIED_QUERIES_TASK'|'IMPORT_ONTOLOGY_TASK'|'DIRECT_MODIFICATION'|null,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
