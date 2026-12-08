<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\DeleteBusinessPlanAttachment;

trait DeleteBusinessPlanAttachmentTrait
{
    /**
     * @param DeleteBusinessPlanAttachmentRequest $args
     * @return DeleteBusinessPlanAttachmentResponse
     */
    public function deleteBusinessPlanAttachment(DeleteBusinessPlanAttachmentRequest $args)
    {
        $result = parent::deleteBusinessPlanAttachment($args->toArray());
        return new DeleteBusinessPlanAttachmentResponse($result->toArray());
    }
}
