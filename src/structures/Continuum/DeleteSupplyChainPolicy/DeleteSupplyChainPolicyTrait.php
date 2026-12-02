<?php

namespace Sunaoka\Aws\Structures\Continuum\DeleteSupplyChainPolicy;

trait DeleteSupplyChainPolicyTrait
{
    /**
     * @param DeleteSupplyChainPolicyRequest $args
     * @return void
     */
    public function deleteSupplyChainPolicy(DeleteSupplyChainPolicyRequest $args)
    {
        parent::deleteSupplyChainPolicy($args->toArray());
    }
}
