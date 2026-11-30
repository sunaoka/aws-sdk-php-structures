<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\ListManagedWorkgroups;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $sourceArn
 * @property string|null $nextToken
 * @property int<1, 100>|null $maxResults
 */
class ListManagedWorkgroupsRequest extends Request
{
    /**
     * @param array{
     *     sourceArn?: string|null,
     *     nextToken?: string|null,
     *     maxResults?: int<1, 100>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
