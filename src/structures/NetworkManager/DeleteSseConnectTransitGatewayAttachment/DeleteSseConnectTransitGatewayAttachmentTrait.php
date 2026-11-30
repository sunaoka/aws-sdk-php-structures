<?php

namespace Sunaoka\Aws\Structures\NetworkManager\DeleteSseConnectTransitGatewayAttachment;

trait DeleteSseConnectTransitGatewayAttachmentTrait
{
    /**
     * @param DeleteSseConnectTransitGatewayAttachmentRequest $args
     * @return DeleteSseConnectTransitGatewayAttachmentResponse
     */
    public function deleteSseConnectTransitGatewayAttachment(DeleteSseConnectTransitGatewayAttachmentRequest $args)
    {
        $result = parent::deleteSseConnectTransitGatewayAttachment($args->toArray());
        return new DeleteSseConnectTransitGatewayAttachmentResponse($result->toArray());
    }
}
