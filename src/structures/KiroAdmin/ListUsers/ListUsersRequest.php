<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\ListUsers;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $profileArn
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListUsersRequest extends Request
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
