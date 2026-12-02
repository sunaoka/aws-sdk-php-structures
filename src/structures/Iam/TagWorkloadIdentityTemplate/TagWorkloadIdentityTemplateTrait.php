<?php

namespace Sunaoka\Aws\Structures\Iam\TagWorkloadIdentityTemplate;

trait TagWorkloadIdentityTemplateTrait
{
    /**
     * @param TagWorkloadIdentityTemplateRequest $args
     * @return void
     */
    public function tagWorkloadIdentityTemplate(TagWorkloadIdentityTemplateRequest $args)
    {
        parent::tagWorkloadIdentityTemplate($args->toArray());
    }
}
