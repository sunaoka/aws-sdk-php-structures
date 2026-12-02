<?php

namespace Sunaoka\Aws\Structures\Iam\CreateWorkloadIdentityTemplate;

trait CreateWorkloadIdentityTemplateTrait
{
    /**
     * @param CreateWorkloadIdentityTemplateRequest $args
     * @return CreateWorkloadIdentityTemplateResponse
     */
    public function createWorkloadIdentityTemplate(CreateWorkloadIdentityTemplateRequest $args)
    {
        $result = parent::createWorkloadIdentityTemplate($args->toArray());
        return new CreateWorkloadIdentityTemplateResponse($result->toArray());
    }
}
