<?php

namespace Sunaoka\Aws\Structures\Assurance\ListControlResources;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string|null $project
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListControlResourcesRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     project?: string|null,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
