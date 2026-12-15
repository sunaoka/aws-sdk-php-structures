<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\DeleteTestTemplate;

trait DeleteTestTemplateTrait
{
    /**
     * @param DeleteTestTemplateRequest $args
     * @return DeleteTestTemplateResponse
     */
    public function deleteTestTemplate(DeleteTestTemplateRequest $args)
    {
        $result = parent::deleteTestTemplate($args->toArray());
        return new DeleteTestTemplateResponse($result->toArray());
    }
}
