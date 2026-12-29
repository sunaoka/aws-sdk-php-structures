<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\ListGroups;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $profileArn
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListGroupsRequest extends Request
{
    /**
     * @param array{
     *     profileArn: string,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
