<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\ConvertRecoveryPointToSnapshot;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $recoveryPointId
 * @property string $snapshotName
 * @property int|null $retentionPeriod
 * @property list<Shapes\Tag>|null $tags
 */
class ConvertRecoveryPointToSnapshotRequest extends Request
{
    /**
     * @param array{
     *     recoveryPointId: string,
     *     snapshotName: string,
     *     retentionPeriod?: int|null,
     *     tags?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
