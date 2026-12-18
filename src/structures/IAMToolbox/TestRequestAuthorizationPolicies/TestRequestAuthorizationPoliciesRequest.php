<?php

namespace Sunaoka\Aws\Structures\IAMToolbox\TestRequestAuthorizationPolicies;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $authorizationId
 * @property list<Shapes\PolicyOverride> $policyOverrides
 */
class TestRequestAuthorizationPoliciesRequest extends Request
{
    /**
     * @param array{
     *     authorizationId: string,
     *     policyOverrides: list<Shapes\PolicyOverride>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
