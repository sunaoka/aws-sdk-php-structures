<?php

namespace Sunaoka\Aws\Structures\NetworkManager\GetSseConnectTransitGatewayAttachment;

trait GetSseConnectTransitGatewayAttachmentTrait
{
    /**
     * @param GetSseConnectTransitGatewayAttachmentRequest $args
     * @return GetSseConnectTransitGatewayAttachmentResponse
     */
    public function getSseConnectTransitGatewayAttachment(GetSseConnectTransitGatewayAttachmentRequest $args)
    {
        $result = parent::getSseConnectTransitGatewayAttachment($args->toArray());
        return new GetSseConnectTransitGatewayAttachmentResponse($result->toArray());
    }
}
