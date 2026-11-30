<?php

namespace Sunaoka\Aws\Structures\NetworkManager\CreateSseConnectAttachment;

trait CreateSseConnectAttachmentTrait
{
    /**
     * @param CreateSseConnectAttachmentRequest $args
     * @return CreateSseConnectAttachmentResponse
     */
    public function createSseConnectAttachment(CreateSseConnectAttachmentRequest $args)
    {
        $result = parent::createSseConnectAttachment($args->toArray());
        return new CreateSseConnectAttachmentResponse($result->toArray());
    }
}
