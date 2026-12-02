<?php

namespace Sunaoka\Aws\Structures\Context\ListTasks;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentContextId
 * @property 'PENDING'|'IN_PROGRESS'|'COMPLETED'|'FAILED'|'CANCELLING'|'CANCELLED'|null $status
 * @property 'IMPORT_DATA_DICTIONARY'|'IMPORT_VERIFIED_QUERIES'|'IMPORT_ONTOLOGY'|null $type
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListTasksRequest extends Request
{
    /**
     * @param array{
     *     agentContextId: string,
     *     status?: 'PENDING'|'IN_PROGRESS'|'COMPLETED'|'FAILED'|'CANCELLING'|'CANCELLED'|null,
     *     type?: 'IMPORT_DATA_DICTIONARY'|'IMPORT_VERIFIED_QUERIES'|'IMPORT_ONTOLOGY'|null,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
