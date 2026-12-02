<?php

namespace Sunaoka\Aws\Structures\Continuum\ListDecisionEvidence\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property MandatoryBaselineEvidence|null $mandatoryBaseline
 * @property PolicyRuleMatchEvidence|null $policyRuleMatch
 * @property PolicyExceptionEvidence|null $policyException
 */
class DecisionEvidence extends Shape
{
    /**
     * @param array{
     *     mandatoryBaseline?: MandatoryBaselineEvidence|null,
     *     policyRuleMatch?: PolicyRuleMatchEvidence|null,
     *     policyException?: PolicyExceptionEvidence|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
