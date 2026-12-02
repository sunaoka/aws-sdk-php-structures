<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEnabledFrameworks;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string|null $project
 * @property list<Shapes\EnabledFrameworkFilter>|null $filters
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListEnabledFrameworksRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project?: string|null,
     *     filters?: list<Shapes\EnabledFrameworkFilter>|null,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
