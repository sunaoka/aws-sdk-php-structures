<?php

namespace Sunaoka\Aws\Structures\IAMToolbox\TestRequestAuthorizationPolicies;

trait TestRequestAuthorizationPoliciesTrait
{
    /**
     * @param TestRequestAuthorizationPoliciesRequest $args
     * @return TestRequestAuthorizationPoliciesResponse
     */
    public function testRequestAuthorizationPolicies(TestRequestAuthorizationPoliciesRequest $args)
    {
        $result = parent::testRequestAuthorizationPolicies($args->toArray());
        return new TestRequestAuthorizationPoliciesResponse($result->toArray());
    }
}
