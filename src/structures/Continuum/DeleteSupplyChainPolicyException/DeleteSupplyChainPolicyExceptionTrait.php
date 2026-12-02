<?php

namespace Sunaoka\Aws\Structures\Continuum\DeleteSupplyChainPolicyException;

trait DeleteSupplyChainPolicyExceptionTrait
{
    /**
     * @param DeleteSupplyChainPolicyExceptionRequest $args
     * @return void
     */
    public function deleteSupplyChainPolicyException(DeleteSupplyChainPolicyExceptionRequest $args)
    {
        parent::deleteSupplyChainPolicyException($args->toArray());
    }
}
