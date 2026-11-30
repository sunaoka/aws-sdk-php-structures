<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\ListProfileEntries;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $profileIdentifier
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListProfileEntriesRequest extends Request
{
    /**
     * @param array{
     *     profileIdentifier: string,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
