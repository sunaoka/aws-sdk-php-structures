<?php

namespace Sunaoka\Aws\Structures\NetworkManager\ListSseConnectTransitGatewayAttachments;

trait ListSseConnectTransitGatewayAttachmentsTrait
{
    /**
     * @param ListSseConnectTransitGatewayAttachmentsRequest $args
     * @return ListSseConnectTransitGatewayAttachmentsResponse
     */
    public function listSseConnectTransitGatewayAttachments(ListSseConnectTransitGatewayAttachmentsRequest $args)
    {
        $result = parent::listSseConnectTransitGatewayAttachments($args->toArray());
        return new ListSseConnectTransitGatewayAttachmentsResponse($result->toArray());
    }
}
