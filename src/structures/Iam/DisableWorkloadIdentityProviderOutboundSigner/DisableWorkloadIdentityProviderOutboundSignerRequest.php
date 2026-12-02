<?php

namespace Sunaoka\Aws\Structures\Iam\DisableWorkloadIdentityProviderOutboundSigner;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityProviderArn
 * @property 'X509'|'JWT' $SignerType
 */
class DisableWorkloadIdentityProviderOutboundSignerRequest extends Request
{
    /**
     * @param array{
     *     WorkloadIdentityProviderArn: string,
     *     SignerType: 'X509'|'JWT'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
