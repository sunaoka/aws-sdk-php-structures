<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\ListBusinessPlanAttachments;

trait ListBusinessPlanAttachmentsTrait
{
    /**
     * @param ListBusinessPlanAttachmentsRequest $args
     * @return ListBusinessPlanAttachmentsResponse
     */
    public function listBusinessPlanAttachments(ListBusinessPlanAttachmentsRequest $args)
    {
        $result = parent::listBusinessPlanAttachments($args->toArray());
        return new ListBusinessPlanAttachmentsResponse($result->toArray());
    }
}
