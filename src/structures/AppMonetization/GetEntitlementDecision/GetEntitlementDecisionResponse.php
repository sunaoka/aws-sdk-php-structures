<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetEntitlementDecision;

use Sunaoka\Aws\Structures\Response;

/**
 * @property 'ALLOW'|'DENY' $decision
 * @property Shapes\EntitlementReason $reason
 * @property string|null $planId
 * @property list<Shapes\EntitlementMetricStatus>|null $metrics
 */
class GetEntitlementDecisionResponse extends Response
{
}
