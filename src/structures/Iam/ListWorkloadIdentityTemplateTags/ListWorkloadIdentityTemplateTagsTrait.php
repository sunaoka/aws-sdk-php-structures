<?php

namespace Sunaoka\Aws\Structures\Iam\ListWorkloadIdentityTemplateTags;

trait ListWorkloadIdentityTemplateTagsTrait
{
    /**
     * @param ListWorkloadIdentityTemplateTagsRequest $args
     * @return ListWorkloadIdentityTemplateTagsResponse
     */
    public function listWorkloadIdentityTemplateTags(ListWorkloadIdentityTemplateTagsRequest $args)
    {
        $result = parent::listWorkloadIdentityTemplateTags($args->toArray());
        return new ListWorkloadIdentityTemplateTagsResponse($result->toArray());
    }
}
