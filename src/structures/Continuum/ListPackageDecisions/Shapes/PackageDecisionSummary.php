<?php

namespace Sunaoka\Aws\Structures\Continuum\ListPackageDecisions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $decisionId
 * @property \Aws\Api\DateTimeResult $evaluatedAt
 * @property \Aws\Api\DateTimeResult $completedAt
 * @property string $canonicalPurl
 * @property 'ALLOW'|'DENY' $evaluatedAction
 * @property 'ALLOW'|'DENY' $enforcementAction
 * @property 'NONE'|'AUDIT'|'ENFORCE' $enforcementMode
 * @property 'NO_DENY_MATCH'|'MALICIOUS_PACKAGE'|'POLICY_RULE_MATCHED' $reason
 */
class PackageDecisionSummary extends Shape
{
    /**
     * @param array{
     *     decisionId: string,
     *     evaluatedAt: \Aws\Api\DateTimeResult,
     *     completedAt: \Aws\Api\DateTimeResult,
     *     canonicalPurl: string,
     *     evaluatedAction: 'ALLOW'|'DENY',
     *     enforcementAction: 'ALLOW'|'DENY',
     *     enforcementMode: 'NONE'|'AUDIT'|'ENFORCE',
     *     reason: 'NO_DENY_MATCH'|'MALICIOUS_PACKAGE'|'POLICY_RULE_MATCHED'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
