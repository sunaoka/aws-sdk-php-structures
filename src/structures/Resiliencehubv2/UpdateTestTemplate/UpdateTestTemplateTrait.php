<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\UpdateTestTemplate;

trait UpdateTestTemplateTrait
{
    /**
     * @param UpdateTestTemplateRequest $args
     * @return UpdateTestTemplateResponse
     */
    public function updateTestTemplate(UpdateTestTemplateRequest $args)
    {
        $result = parent::updateTestTemplate($args->toArray());
        return new UpdateTestTemplateResponse($result->toArray());
    }
}
