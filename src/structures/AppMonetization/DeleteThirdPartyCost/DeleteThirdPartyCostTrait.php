<?php

namespace Sunaoka\Aws\Structures\AppMonetization\DeleteThirdPartyCost;

trait DeleteThirdPartyCostTrait
{
    /**
     * @param DeleteThirdPartyCostRequest $args
     * @return DeleteThirdPartyCostResponse
     */
    public function deleteThirdPartyCost(DeleteThirdPartyCostRequest $args)
    {
        $result = parent::deleteThirdPartyCost($args->toArray());
        return new DeleteThirdPartyCostResponse($result->toArray());
    }
}
