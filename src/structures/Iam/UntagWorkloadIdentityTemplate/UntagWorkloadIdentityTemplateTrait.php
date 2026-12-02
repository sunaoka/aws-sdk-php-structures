<?php

namespace Sunaoka\Aws\Structures\Iam\UntagWorkloadIdentityTemplate;

trait UntagWorkloadIdentityTemplateTrait
{
    /**
     * @param UntagWorkloadIdentityTemplateRequest $args
     * @return void
     */
    public function untagWorkloadIdentityTemplate(UntagWorkloadIdentityTemplateRequest $args)
    {
        parent::untagWorkloadIdentityTemplate($args->toArray());
    }
}
