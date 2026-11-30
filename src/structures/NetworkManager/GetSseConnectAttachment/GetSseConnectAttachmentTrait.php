<?php

namespace Sunaoka\Aws\Structures\NetworkManager\GetSseConnectAttachment;

trait GetSseConnectAttachmentTrait
{
    /**
     * @param GetSseConnectAttachmentRequest $args
     * @return GetSseConnectAttachmentResponse
     */
    public function getSseConnectAttachment(GetSseConnectAttachmentRequest $args)
    {
        $result = parent::getSseConnectAttachment($args->toArray());
        return new GetSseConnectAttachmentResponse($result->toArray());
    }
}
