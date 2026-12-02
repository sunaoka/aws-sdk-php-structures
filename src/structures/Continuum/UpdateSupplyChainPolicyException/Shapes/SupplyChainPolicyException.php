<?php

namespace Sunaoka\Aws\Structures\Continuum\UpdateSupplyChainPolicyException\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property string $policyArn
 * @property list<string> $ruleIds
 * @property PackageIdentity $package
 * @property string $justification
 * @property \Aws\Api\DateTimeResult $expiresAt
 */
class SupplyChainPolicyException extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     policyArn: string,
     *     ruleIds: list<string>,
     *     package: PackageIdentity,
     *     justification: string,
     *     expiresAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
