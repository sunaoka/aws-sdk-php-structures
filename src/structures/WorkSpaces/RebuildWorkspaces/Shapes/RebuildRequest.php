<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\RebuildWorkspaces\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $WorkspaceId
 * @property \Aws\Api\DateTimeResult|null $SelectedSnapshotTimestamp
 */
class RebuildRequest extends Shape
{
    /**
     * @param array{
     *     WorkspaceId: string,
     *     SelectedSnapshotTimestamp?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
