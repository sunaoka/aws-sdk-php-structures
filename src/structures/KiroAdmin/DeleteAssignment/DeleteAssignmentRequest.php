<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\DeleteAssignment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $principalId
 * @property 'USER'|'GROUP'|null $principalType
 * @property 'IMMEDIATE'|'END_OF_PERIOD'|null $deletionMode
 * @property 'CREDIT_POOL'|'KIRO_PRO'|'KIRO_PRO_PLUS'|'KIRO_POWER'|'KIRO_PRO_MAX'|null $subscriptionType
 * @property 'PRINCIPAL'|'RECONCILE_STALE'|null $deletionScope
 */
class DeleteAssignmentRequest extends Request
{
    /**
     * @param array{
     *     principalId?: string|null,
     *     principalType?: 'USER'|'GROUP'|null,
     *     deletionMode?: 'IMMEDIATE'|'END_OF_PERIOD'|null,
     *     subscriptionType?: 'CREDIT_POOL'|'KIRO_PRO'|'KIRO_PRO_PLUS'|'KIRO_POWER'|'KIRO_PRO_MAX'|null,
     *     deletionScope?: 'PRINCIPAL'|'RECONCILE_STALE'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
