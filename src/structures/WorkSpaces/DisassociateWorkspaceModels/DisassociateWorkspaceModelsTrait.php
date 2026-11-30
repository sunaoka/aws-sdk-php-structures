<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DisassociateWorkspaceModels;

trait DisassociateWorkspaceModelsTrait
{
    /**
     * @param DisassociateWorkspaceModelsRequest $args
     * @return DisassociateWorkspaceModelsResponse
     */
    public function disassociateWorkspaceModels(DisassociateWorkspaceModelsRequest $args)
    {
        $result = parent::disassociateWorkspaceModels($args->toArray());
        return new DisassociateWorkspaceModelsResponse($result->toArray());
    }
}
