<?php

namespace Sunaoka\Aws\Structures\Continuum\ListSupplyChainPolicyExceptions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property string $arn
 * @property string $name
 * @property string $policyArn
 * @property list<string> $ruleIds
 * @property 'ACTIVE'|'EXPIRED' $status
 * @property \Aws\Api\DateTimeResult $expiresAt
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class PolicyExceptionSummary extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     arn: string,
     *     name: string,
     *     policyArn: string,
     *     ruleIds: list<string>,
     *     status: 'ACTIVE'|'EXPIRED',
     *     expiresAt: \Aws\Api\DateTimeResult,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
