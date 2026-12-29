<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\CreateAssignment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $principalId
 * @property 'USER'|'GROUP'|null $principalType
 * @property 'CREDIT_POOL'|'KIRO_PRO'|'KIRO_PRO_PLUS'|'KIRO_POWER'|'KIRO_PRO_MAX'|null $subscriptionType
 * @property 'ASSIGN_PRINCIPAL'|'CREATE_POOL'|null $assignmentType
 */
class CreateAssignmentRequest extends Request
{
    /**
     * @param array{
     *     principalId?: string|null,
     *     principalType?: 'USER'|'GROUP'|null,
     *     subscriptionType?: 'CREDIT_POOL'|'KIRO_PRO'|'KIRO_PRO_PLUS'|'KIRO_POWER'|'KIRO_PRO_MAX'|null,
     *     assignmentType?: 'ASSIGN_PRINCIPAL'|'CREATE_POOL'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
