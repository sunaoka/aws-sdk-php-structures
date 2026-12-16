<?php

namespace Sunaoka\Aws\Structures\SecurityHub\EnableSecurityHubV2;

use Sunaoka\Aws\Structures\Request;

/**
 * @property array<string, string>|null $Tags
 * @property 'SECURITYHUB'|'SECURITYHUB_ESSENTIALS'|null $SecurityHubPlan
 */
class EnableSecurityHubV2Request extends Request
{
    /**
     * @param array{
     *     Tags?: array<string, string>|null,
     *     SecurityHubPlan?: 'SECURITYHUB'|'SECURITYHUB_ESSENTIALS'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
