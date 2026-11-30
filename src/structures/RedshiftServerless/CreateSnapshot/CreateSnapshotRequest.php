<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateSnapshot;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $namespaceName
 * @property string $snapshotName
 * @property int|null $retentionPeriod
 * @property list<Shapes\Tag>|null $tags
 */
class CreateSnapshotRequest extends Request
{
    /**
     * @param array{
     *     namespaceName: string,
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
