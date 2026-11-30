<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DisassociateAccountModels;

trait DisassociateAccountModelsTrait
{
    /**
     * @param DisassociateAccountModelsRequest $args
     * @return DisassociateAccountModelsResponse
     */
    public function disassociateAccountModels(DisassociateAccountModelsRequest $args)
    {
        $result = parent::disassociateAccountModels($args->toArray());
        return new DisassociateAccountModelsResponse($result->toArray());
    }
}
