<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\ListAssignments;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'SUBSCRIPTION'|'CREDIT_POOL' $assignmentCategory
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListAssignmentsRequest extends Request
{
    /**
     * @param array{
     *     assignmentCategory: 'SUBSCRIPTION'|'CREDIT_POOL',
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
