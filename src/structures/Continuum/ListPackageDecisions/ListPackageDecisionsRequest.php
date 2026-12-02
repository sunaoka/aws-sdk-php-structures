<?php

namespace Sunaoka\Aws\Structures\Continuum\ListPackageDecisions;

use Sunaoka\Aws\Structures\Request;

/**
 * @property \Aws\Api\DateTimeResult|null $completedAfter
 * @property \Aws\Api\DateTimeResult|null $completedBefore
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 */
class ListPackageDecisionsRequest extends Request
{
    /**
     * @param array{
     *     completedAfter?: \Aws\Api\DateTimeResult|null,
     *     completedBefore?: \Aws\Api\DateTimeResult|null,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
