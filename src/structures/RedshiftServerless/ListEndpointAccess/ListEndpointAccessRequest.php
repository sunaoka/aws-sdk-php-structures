<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\ListEndpointAccess;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $nextToken
 * @property int<1, 100>|null $maxResults
 * @property string|null $workgroupName
 * @property string|null $vpcId
 * @property string|null $ownerAccount
 */
class ListEndpointAccessRequest extends Request
{
    /**
     * @param array{
     *     nextToken?: string|null,
     *     maxResults?: int<1, 100>|null,
     *     workgroupName?: string|null,
     *     vpcId?: string|null,
     *     ownerAccount?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
