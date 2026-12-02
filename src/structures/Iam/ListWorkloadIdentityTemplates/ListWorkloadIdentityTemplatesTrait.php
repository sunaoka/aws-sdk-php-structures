<?php

namespace Sunaoka\Aws\Structures\Iam\ListWorkloadIdentityTemplates;

trait ListWorkloadIdentityTemplatesTrait
{
    /**
     * @param ListWorkloadIdentityTemplatesRequest $args
     * @return ListWorkloadIdentityTemplatesResponse
     */
    public function listWorkloadIdentityTemplates(ListWorkloadIdentityTemplatesRequest $args)
    {
        $result = parent::listWorkloadIdentityTemplates($args->toArray());
        return new ListWorkloadIdentityTemplatesResponse($result->toArray());
    }
}
