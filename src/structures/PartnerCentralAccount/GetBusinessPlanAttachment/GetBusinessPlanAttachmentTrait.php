<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\GetBusinessPlanAttachment;

trait GetBusinessPlanAttachmentTrait
{
    /**
     * @param GetBusinessPlanAttachmentRequest $args
     * @return GetBusinessPlanAttachmentResponse
     */
    public function getBusinessPlanAttachment(GetBusinessPlanAttachmentRequest $args)
    {
        $result = parent::getBusinessPlanAttachment($args->toArray());
        return new GetBusinessPlanAttachmentResponse($result->toArray());
    }
}
