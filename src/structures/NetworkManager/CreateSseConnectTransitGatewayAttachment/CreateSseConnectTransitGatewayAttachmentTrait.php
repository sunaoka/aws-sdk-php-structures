<?php

namespace Sunaoka\Aws\Structures\NetworkManager\CreateSseConnectTransitGatewayAttachment;

trait CreateSseConnectTransitGatewayAttachmentTrait
{
    /**
     * @param CreateSseConnectTransitGatewayAttachmentRequest $args
     * @return CreateSseConnectTransitGatewayAttachmentResponse
     */
    public function createSseConnectTransitGatewayAttachment(CreateSseConnectTransitGatewayAttachmentRequest $args)
    {
        $result = parent::createSseConnectTransitGatewayAttachment($args->toArray());
        return new CreateSseConnectTransitGatewayAttachmentResponse($result->toArray());
    }
}
