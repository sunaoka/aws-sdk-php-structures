<?php

namespace Sunaoka\Aws\Structures\Continuum\GetPackageDecision;

use Sunaoka\Aws\Structures\Response;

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
class GetPackageDecisionResponse extends Response
{
}
