<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\GetSnapshot;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $snapshotName
 * @property string|null $ownerAccount
 * @property string|null $snapshotArn
 */
class GetSnapshotRequest extends Request
{
    /**
     * @param array{
     *     snapshotName?: string|null,
     *     ownerAccount?: string|null,
     *     snapshotArn?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
