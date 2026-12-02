<?php

namespace Sunaoka\Aws\Structures\Assurance\ListPermissionSets;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListPermissionSetsRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
