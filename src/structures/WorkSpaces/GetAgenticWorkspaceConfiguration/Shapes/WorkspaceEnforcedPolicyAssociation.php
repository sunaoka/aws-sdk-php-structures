<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\GetAgenticWorkspaceConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $PolicyId
 * @property 'PENDING_UPDATE'|'IN_SYNC'|'FAILED'|null $SyncStatus
 * @property 'POLICY_APPLY_FAILED'|null $ErrorCode
 * @property string|null $ErrorMessage
 */
class WorkspaceEnforcedPolicyAssociation extends Shape
{
    /**
     * @param array{
     *     PolicyId: string,
     *     SyncStatus?: 'PENDING_UPDATE'|'IN_SYNC'|'FAILED'|null,
     *     ErrorCode?: 'POLICY_APPLY_FAILED'|null,
     *     ErrorMessage?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
