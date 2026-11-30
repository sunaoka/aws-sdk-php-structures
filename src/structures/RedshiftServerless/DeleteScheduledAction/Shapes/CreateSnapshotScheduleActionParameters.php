<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\DeleteScheduledAction\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $namespaceName
 * @property string $snapshotNamePrefix
 * @property int|null $retentionPeriod
 * @property list<Tag>|null $tags
 */
class CreateSnapshotScheduleActionParameters extends Shape
{
    /**
     * @param array{
     *     namespaceName: string,
     *     snapshotNamePrefix: string,
     *     retentionPeriod?: int|null,
     *     tags?: list<Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
