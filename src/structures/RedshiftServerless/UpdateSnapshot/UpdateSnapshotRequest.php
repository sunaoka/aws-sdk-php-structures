<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\UpdateSnapshot;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $snapshotName
 * @property int|null $retentionPeriod
 */
class UpdateSnapshotRequest extends Request
{
    /**
     * @param array{
     *     snapshotName: string,
     *     retentionPeriod?: int|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
