<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\AssociateAgentEnforcedPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkspaceId
 * @property string $PolicyId
 */
class AssociateAgentEnforcedPolicyRequest extends Request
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
