<?php

namespace Sunaoka\Aws\Structures\SecurityHub\DescribeSecurityHubV2;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $HubV2Arn
 * @property string|null $SubscribedAt
 * @property array<string, Shapes\FeatureDetail>|null $Features
 * @property 'SECURITYHUB'|'SECURITYHUB_ESSENTIALS'|null $SecurityHubPlan
 */
class DescribeSecurityHubV2Response extends Response
{
}
