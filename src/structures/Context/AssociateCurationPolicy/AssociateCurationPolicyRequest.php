<?php

namespace Sunaoka\Aws\Structures\Context\AssociateCurationPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentContextId
 * @property string $curationPolicyId
 */
class AssociateCurationPolicyRequest extends Request
{
    /**
     * @param array{
     *     agentContextId: string,
     *     curationPolicyId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
