<?php

namespace Sunaoka\Aws\Structures\BackupExternal\VerifyNodes;

trait VerifyNodesTrait
{
    /**
     * @param VerifyNodesRequest $args
     * @return VerifyNodesResponse
     */
    public function verifyNodes(VerifyNodesRequest $args)
    {
        $result = parent::verifyNodes($args->toArray());
        return new VerifyNodesResponse($result->toArray());
    }
}
