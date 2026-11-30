<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\ListTableRestoreStatus;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $nextToken
 * @property int<1, 100>|null $maxResults
 * @property string|null $namespaceName
 * @property string|null $workgroupName
 */
class ListTableRestoreStatusRequest extends Request
{
    /**
     * @param array{
     *     nextToken?: string|null,
     *     maxResults?: int<1, 100>|null,
     *     namespaceName?: string|null,
     *     workgroupName?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
