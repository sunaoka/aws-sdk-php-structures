<?php

namespace Sunaoka\Aws\Structures\Context\DisassociateCurationPolicy;

trait DisassociateCurationPolicyTrait
{
    /**
     * @param DisassociateCurationPolicyRequest $args
     * @return DisassociateCurationPolicyResponse
     */
    public function disassociateCurationPolicy(DisassociateCurationPolicyRequest $args)
    {
        $result = parent::disassociateCurationPolicy($args->toArray());
        return new DisassociateCurationPolicyResponse($result->toArray());
    }
}
