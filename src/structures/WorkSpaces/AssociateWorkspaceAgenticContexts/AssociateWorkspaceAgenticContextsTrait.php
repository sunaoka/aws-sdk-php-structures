<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\AssociateWorkspaceAgenticContexts;

trait AssociateWorkspaceAgenticContextsTrait
{
    /**
     * @param AssociateWorkspaceAgenticContextsRequest $args
     * @return AssociateWorkspaceAgenticContextsResponse
     */
    public function associateWorkspaceAgenticContexts(AssociateWorkspaceAgenticContextsRequest $args)
    {
        $result = parent::associateWorkspaceAgenticContexts($args->toArray());
        return new AssociateWorkspaceAgenticContextsResponse($result->toArray());
    }
}
