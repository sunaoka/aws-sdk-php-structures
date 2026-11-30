<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\DeleteNamespace;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $namespaceName
 * @property string|null $finalSnapshotName
 * @property int|null $finalSnapshotRetentionPeriod
 */
class DeleteNamespaceRequest extends Request
{
    /**
     * @param array{
     *     namespaceName: string,
     *     finalSnapshotName?: string|null,
     *     finalSnapshotRetentionPeriod?: int|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
