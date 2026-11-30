<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\ListProfiles;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $name
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListProfilesRequest extends Request
{
    /**
     * @param array{
     *     name?: string|null,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
