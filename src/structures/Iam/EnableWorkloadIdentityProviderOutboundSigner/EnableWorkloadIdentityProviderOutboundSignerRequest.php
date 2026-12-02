<?php

namespace Sunaoka\Aws\Structures\Iam\EnableWorkloadIdentityProviderOutboundSigner;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityProviderArn
 * @property 'X509'|'JWT' $SignerType
 * @property int<1, 48>|null $SigningDelayInHours
 */
class EnableWorkloadIdentityProviderOutboundSignerRequest extends Request
{
    /**
     * @param array{
     *     WorkloadIdentityProviderArn: string,
     *     SignerType: 'X509'|'JWT',
     *     SigningDelayInHours?: int<1, 48>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
