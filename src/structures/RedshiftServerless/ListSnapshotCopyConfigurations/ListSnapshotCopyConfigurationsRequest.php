<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\ListSnapshotCopyConfigurations;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $namespaceName
 * @property string|null $nextToken
 * @property int<1, 100>|null $maxResults
 */
class ListSnapshotCopyConfigurationsRequest extends Request
{
    /**
     * @param array{
     *     namespaceName?: string|null,
     *     nextToken?: string|null,
     *     maxResults?: int<1, 100>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
