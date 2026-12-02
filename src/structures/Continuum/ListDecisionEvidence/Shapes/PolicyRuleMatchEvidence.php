<?php

namespace Sunaoka\Aws\Structures\Continuum\ListDecisionEvidence\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $policyArn
 * @property string $ruleId
 * @property 'NONE'|'AUDIT'|'ENFORCE' $enforcementMode
 */
class PolicyRuleMatchEvidence extends Shape
{
    /**
     * @param array{
     *     policyArn: string,
     *     ruleId: string,
     *     enforcementMode: 'NONE'|'AUDIT'|'ENFORCE'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
