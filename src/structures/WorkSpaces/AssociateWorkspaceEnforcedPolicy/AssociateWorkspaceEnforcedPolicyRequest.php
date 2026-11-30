<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\AssociateWorkspaceEnforcedPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkspaceId
 * @property string $PolicyId
 */
class AssociateWorkspaceEnforcedPolicyRequest extends Request
{
    /**
     * @param array{
     *     WorkspaceId: string,
     *     PolicyId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
