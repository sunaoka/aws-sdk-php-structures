<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\RestoreWorkspace;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkspaceId
 * @property \Aws\Api\DateTimeResult|null $SelectedSnapshotTimestamp
 */
class RestoreWorkspaceRequest extends Request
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
