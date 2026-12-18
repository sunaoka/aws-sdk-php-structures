<?php

namespace Sunaoka\Aws\Structures\IAMToolbox\TestRequestAuthorizationPolicies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $policyUri
 * @property Document $policyDocument
 */
class PolicyOverride extends Shape
{
    /**
     * @param array{
     *     policyUri: string,
     *     policyDocument: Document
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
