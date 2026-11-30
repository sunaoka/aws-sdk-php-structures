<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\ListExtensionVersions;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $identifier
 * @property string|null $versionSelector
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListExtensionVersionsRequest extends Request
{
    /**
     * @param array{
     *     identifier: string,
     *     versionSelector?: string|null,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
