<?php

namespace Sunaoka\Aws\Structures\Assurance\ListControls;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlGroupId
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListControlsRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlGroupId: string,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
