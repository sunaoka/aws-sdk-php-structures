<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\CreateTestTemplateVersion;

trait CreateTestTemplateVersionTrait
{
    /**
     * @param CreateTestTemplateVersionRequest $args
     * @return CreateTestTemplateVersionResponse
     */
    public function createTestTemplateVersion(CreateTestTemplateVersionRequest $args)
    {
        $result = parent::createTestTemplateVersion($args->toArray());
        return new CreateTestTemplateVersionResponse($result->toArray());
    }
}
