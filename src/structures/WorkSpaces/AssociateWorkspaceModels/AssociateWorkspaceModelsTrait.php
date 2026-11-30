<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\AssociateWorkspaceModels;

trait AssociateWorkspaceModelsTrait
{
    /**
     * @param AssociateWorkspaceModelsRequest $args
     * @return AssociateWorkspaceModelsResponse
     */
    public function associateWorkspaceModels(AssociateWorkspaceModelsRequest $args)
    {
        $result = parent::associateWorkspaceModels($args->toArray());
        return new AssociateWorkspaceModelsResponse($result->toArray());
    }
}
