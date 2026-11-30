<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\AssociateWorkspaceAgenticConnectors;

trait AssociateWorkspaceAgenticConnectorsTrait
{
    /**
     * @param AssociateWorkspaceAgenticConnectorsRequest $args
     * @return AssociateWorkspaceAgenticConnectorsResponse
     */
    public function associateWorkspaceAgenticConnectors(AssociateWorkspaceAgenticConnectorsRequest $args)
    {
        $result = parent::associateWorkspaceAgenticConnectors($args->toArray());
        return new AssociateWorkspaceAgenticConnectorsResponse($result->toArray());
    }
}
