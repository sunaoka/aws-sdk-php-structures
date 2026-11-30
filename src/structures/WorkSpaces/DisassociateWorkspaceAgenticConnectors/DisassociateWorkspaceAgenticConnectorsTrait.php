<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DisassociateWorkspaceAgenticConnectors;

trait DisassociateWorkspaceAgenticConnectorsTrait
{
    /**
     * @param DisassociateWorkspaceAgenticConnectorsRequest $args
     * @return DisassociateWorkspaceAgenticConnectorsResponse
     */
    public function disassociateWorkspaceAgenticConnectors(DisassociateWorkspaceAgenticConnectorsRequest $args)
    {
        $result = parent::disassociateWorkspaceAgenticConnectors($args->toArray());
        return new DisassociateWorkspaceAgenticConnectorsResponse($result->toArray());
    }
}
