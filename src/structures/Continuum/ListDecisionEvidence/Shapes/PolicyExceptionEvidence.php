<?php

namespace Sunaoka\Aws\Structures\Continuum\ListDecisionEvidence\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $exceptionArn
 * @property string $policyArn
 * @property list<string> $ruleIds
 */
class PolicyExceptionEvidence extends Shape
{
    /**
     * @param array{
     *     exceptionArn: string,
     *     policyArn: string,
     *     ruleIds: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
