<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\ListAssignments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $principalId
 * @property 'USER'|'GROUP' $principalType
 * @property 'CREDIT_POOL'|'KIRO_PRO'|'KIRO_PRO_PLUS'|'KIRO_POWER'|'KIRO_PRO_MAX' $subscriptionType
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $expiresAt
 * @property 'CREDIT_POOL'|'KIRO_PRO'|'KIRO_PRO_PLUS'|'KIRO_POWER'|'KIRO_PRO_MAX'|null $scheduledSubscriptionType
 * @property \Aws\Api\DateTimeResult|null $scheduledChangeAt
 */
class AssignmentSummary extends Shape
{
    /**
     * @param array{
     *     principalId: string,
     *     principalType: 'USER'|'GROUP',
     *     subscriptionType: 'CREDIT_POOL'|'KIRO_PRO'|'KIRO_PRO_PLUS'|'KIRO_POWER'|'KIRO_PRO_MAX',
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     expiresAt?: \Aws\Api\DateTimeResult|null,
     *     scheduledSubscriptionType?: 'CREDIT_POOL'|'KIRO_PRO'|'KIRO_PRO_PLUS'|'KIRO_POWER'|'KIRO_PRO_MAX'|null,
     *     scheduledChangeAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
