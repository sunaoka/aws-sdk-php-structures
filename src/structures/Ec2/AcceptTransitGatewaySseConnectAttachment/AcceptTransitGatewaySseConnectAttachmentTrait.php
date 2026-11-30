<?php

namespace Sunaoka\Aws\Structures\Ec2\AcceptTransitGatewaySseConnectAttachment;

trait AcceptTransitGatewaySseConnectAttachmentTrait
{
    /**
     * @param AcceptTransitGatewaySseConnectAttachmentRequest $args
     * @return AcceptTransitGatewaySseConnectAttachmentResponse
     */
    public function acceptTransitGatewaySseConnectAttachment(AcceptTransitGatewaySseConnectAttachmentRequest $args)
    {
        $result = parent::acceptTransitGatewaySseConnectAttachment($args->toArray());
        return new AcceptTransitGatewaySseConnectAttachmentResponse($result->toArray());
    }
}
