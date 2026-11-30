<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DisassociateWorkspaceAgenticContexts;

trait DisassociateWorkspaceAgenticContextsTrait
{
    /**
     * @param DisassociateWorkspaceAgenticContextsRequest $args
     * @return DisassociateWorkspaceAgenticContextsResponse
     */
    public function disassociateWorkspaceAgenticContexts(DisassociateWorkspaceAgenticContextsRequest $args)
    {
        $result = parent::disassociateWorkspaceAgenticContexts($args->toArray());
        return new DisassociateWorkspaceAgenticContextsResponse($result->toArray());
    }
}
