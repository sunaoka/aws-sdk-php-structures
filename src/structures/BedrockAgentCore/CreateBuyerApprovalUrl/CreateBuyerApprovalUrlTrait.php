<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCore\CreateBuyerApprovalUrl;

trait CreateBuyerApprovalUrlTrait
{
    /**
     * @param CreateBuyerApprovalUrlRequest $args
     * @return CreateBuyerApprovalUrlResponse
     */
    public function createBuyerApprovalUrl(CreateBuyerApprovalUrlRequest $args)
    {
        $result = parent::createBuyerApprovalUrl($args->toArray());
        return new CreateBuyerApprovalUrlResponse($result->toArray());
    }
}
