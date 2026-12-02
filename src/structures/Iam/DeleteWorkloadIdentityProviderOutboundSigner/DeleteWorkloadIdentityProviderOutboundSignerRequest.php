<?php

namespace Sunaoka\Aws\Structures\Iam\DeleteWorkloadIdentityProviderOutboundSigner;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityProviderArn
 * @property Shapes\WorkloadIdentityOutboundSignerConfiguration $OutboundSigner
 */
class DeleteWorkloadIdentityProviderOutboundSignerRequest extends Request
{
    /**
     * @param array{
     *     WorkloadIdentityProviderArn: string,
     *     OutboundSigner: Shapes\WorkloadIdentityOutboundSignerConfiguration
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
