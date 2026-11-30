<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DeleteWorkspaceEnforcedPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $PolicyId
 */
class DeleteWorkspaceEnforcedPolicyRequest extends Request
{
    /**
     * @param array{PolicyId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
