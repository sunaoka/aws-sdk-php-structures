<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListAgenticConnectors;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'ACTIVATED'|'DEACTIVATED'|'PENDING'|'PENDING_DELETE'|'ACTIVATION_ERROR'|'DEACTIVATION_ERROR'|null $ActivationStatus
 * @property int<1, 25>|null $MaxResults
 * @property string|null $NextToken
 */
class ListAgenticConnectorsRequest extends Request
{
    /**
     * @param array{
     *     ActivationStatus?: 'ACTIVATED'|'DEACTIVATED'|'PENDING'|'PENDING_DELETE'|'ACTIVATION_ERROR'|'DEACTIVATION_ERROR'|null,
     *     MaxResults?: int<1, 25>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
