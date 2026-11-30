<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetWorkspaceEnforcedPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<string> $PolicyIds
 */
class BatchGetWorkspaceEnforcedPolicyRequest extends Request
{
    /**
     * @param array{PolicyIds: list<string>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
