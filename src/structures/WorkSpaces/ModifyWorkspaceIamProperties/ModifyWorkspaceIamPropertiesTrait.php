<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ModifyWorkspaceIamProperties;

trait ModifyWorkspaceIamPropertiesTrait
{
    /**
     * @param ModifyWorkspaceIamPropertiesRequest $args
     * @return ModifyWorkspaceIamPropertiesResponse
     */
    public function modifyWorkspaceIamProperties(ModifyWorkspaceIamPropertiesRequest $args)
    {
        $result = parent::modifyWorkspaceIamProperties($args->toArray());
        return new ModifyWorkspaceIamPropertiesResponse($result->toArray());
    }
}
