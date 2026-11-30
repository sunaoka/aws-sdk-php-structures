<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\AssociateAccountModels;

trait AssociateAccountModelsTrait
{
    /**
     * @param AssociateAccountModelsRequest $args
     * @return AssociateAccountModelsResponse
     */
    public function associateAccountModels(AssociateAccountModelsRequest $args)
    {
        $result = parent::associateAccountModels($args->toArray());
        return new AssociateAccountModelsResponse($result->toArray());
    }
}
