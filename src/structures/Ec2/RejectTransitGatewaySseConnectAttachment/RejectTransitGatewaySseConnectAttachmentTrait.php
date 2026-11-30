<?php

namespace Sunaoka\Aws\Structures\Ec2\RejectTransitGatewaySseConnectAttachment;

trait RejectTransitGatewaySseConnectAttachmentTrait
{
    /**
     * @param RejectTransitGatewaySseConnectAttachmentRequest $args
     * @return RejectTransitGatewaySseConnectAttachmentResponse
     */
    public function rejectTransitGatewaySseConnectAttachment(RejectTransitGatewaySseConnectAttachmentRequest $args)
    {
        $result = parent::rejectTransitGatewaySseConnectAttachment($args->toArray());
        return new RejectTransitGatewaySseConnectAttachmentResponse($result->toArray());
    }
}
