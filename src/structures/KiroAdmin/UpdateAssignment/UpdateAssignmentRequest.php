<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\UpdateAssignment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $principalId
 * @property 'USER'|'GROUP' $principalType
 * @property 'CREDIT_POOL'|'KIRO_PRO'|'KIRO_PRO_PLUS'|'KIRO_POWER'|'KIRO_PRO_MAX'|null $subscriptionType
 */
class UpdateAssignmentRequest extends Request
{
    /**
     * @param array{
     *     principalId: string,
     *     principalType: 'USER'|'GROUP',
     *     subscriptionType?: 'CREDIT_POOL'|'KIRO_PRO'|'KIRO_PRO_PLUS'|'KIRO_POWER'|'KIRO_PRO_MAX'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
