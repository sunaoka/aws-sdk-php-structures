<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListNetworkConnectors;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'CREATING'|'ACTIVE'|'CREATE_FAILED'|'UPDATING'|'UPDATE_FAILED'|'DELETING'|'DELETE_FAILED'|null $StatusFilter
 * @property int<1, 50>|null $MaxResults
 * @property string|null $NextToken
 */
class ListNetworkConnectorsRequest extends Request
{
    /**
     * @param array{
     *     StatusFilter?: 'CREATING'|'ACTIVE'|'CREATE_FAILED'|'UPDATING'|'UPDATE_FAILED'|'DELETING'|'DELETE_FAILED'|null,
     *     MaxResults?: int<1, 50>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
