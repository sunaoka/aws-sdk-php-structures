<?php

namespace Sunaoka\Aws\Structures\Iam\UpdateWorkloadIdentityProviderOutboundSigner;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkloadIdentityProviderArn
 * @property Shapes\WorkloadIdentityOutboundSignerConfiguration $OutboundSigner
 * @property int<1, 48>|null $SigningDelayInHours
 */
class UpdateWorkloadIdentityProviderOutboundSignerRequest extends Request
{
    /**
     * @param array{
     *     WorkloadIdentityProviderArn: string,
     *     OutboundSigner: Shapes\WorkloadIdentityOutboundSignerConfiguration,
     *     SigningDelayInHours?: int<1, 48>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
