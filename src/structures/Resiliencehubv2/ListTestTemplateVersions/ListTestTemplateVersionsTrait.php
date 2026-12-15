<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\ListTestTemplateVersions;

trait ListTestTemplateVersionsTrait
{
    /**
     * @param ListTestTemplateVersionsRequest $args
     * @return ListTestTemplateVersionsResponse
     */
    public function listTestTemplateVersions(ListTestTemplateVersionsRequest $args)
    {
        $result = parent::listTestTemplateVersions($args->toArray());
        return new ListTestTemplateVersionsResponse($result->toArray());
    }
}
