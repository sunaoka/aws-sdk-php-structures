<?php

namespace Sunaoka\Aws\Structures\Iam\DeleteWorkloadIdentityTemplate;

trait DeleteWorkloadIdentityTemplateTrait
{
    /**
     * @param DeleteWorkloadIdentityTemplateRequest $args
     * @return DeleteWorkloadIdentityTemplateResponse
     */
    public function deleteWorkloadIdentityTemplate(DeleteWorkloadIdentityTemplateRequest $args)
    {
        $result = parent::deleteWorkloadIdentityTemplate($args->toArray());
        return new DeleteWorkloadIdentityTemplateResponse($result->toArray());
    }
}
