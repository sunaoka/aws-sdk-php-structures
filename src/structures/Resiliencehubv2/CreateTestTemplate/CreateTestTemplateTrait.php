<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\CreateTestTemplate;

trait CreateTestTemplateTrait
{
    /**
     * @param CreateTestTemplateRequest $args
     * @return CreateTestTemplateResponse
     */
    public function createTestTemplate(CreateTestTemplateRequest $args)
    {
        $result = parent::createTestTemplate($args->toArray());
        return new CreateTestTemplateResponse($result->toArray());
    }
}
