<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetThirdPartyCost;

trait GetThirdPartyCostTrait
{
    /**
     * @param GetThirdPartyCostRequest $args
     * @return GetThirdPartyCostResponse
     */
    public function getThirdPartyCost(GetThirdPartyCostRequest $args)
    {
        $result = parent::getThirdPartyCost($args->toArray());
        return new GetThirdPartyCostResponse($result->toArray());
    }
}
