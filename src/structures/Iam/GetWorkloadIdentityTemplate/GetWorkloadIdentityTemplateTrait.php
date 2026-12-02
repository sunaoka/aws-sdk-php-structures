<?php

namespace Sunaoka\Aws\Structures\Iam\GetWorkloadIdentityTemplate;

trait GetWorkloadIdentityTemplateTrait
{
    /**
     * @param GetWorkloadIdentityTemplateRequest $args
     * @return GetWorkloadIdentityTemplateResponse
     */
    public function getWorkloadIdentityTemplate(GetWorkloadIdentityTemplateRequest $args)
    {
        $result = parent::getWorkloadIdentityTemplate($args->toArray());
        return new GetWorkloadIdentityTemplateResponse($result->toArray());
    }
}
