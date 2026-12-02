<?php

namespace Sunaoka\Aws\Structures\Assurance\ListFrameworks;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'MANAGED'|'CUSTOM'|null $type
 * @property string $environmentArn
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListFrameworksRequest extends Request
{
    /**
     * @param array{
     *     type?: 'MANAGED'|'CUSTOM'|null,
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
