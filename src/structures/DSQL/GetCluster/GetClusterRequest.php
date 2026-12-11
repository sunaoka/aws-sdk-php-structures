<?php

namespace Sunaoka\Aws\Structures\DSQL\GetCluster;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $identifier
 * @property bool|null $includeDeleted
 */
class GetClusterRequest extends Request
{
    /**
     * @param array{
     *     identifier: string,
     *     includeDeleted?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
