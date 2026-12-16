<?php

namespace Sunaoka\Aws\Structures\SecurityHub\UpdateSecurityHubV2;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'SECURITYHUB'|'SECURITYHUB_ESSENTIALS' $SecurityHubPlan
 */
class UpdateSecurityHubV2Request extends Request
{
    /**
     * @param array{SecurityHubPlan: 'SECURITYHUB'|'SECURITYHUB_ESSENTIALS'} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
