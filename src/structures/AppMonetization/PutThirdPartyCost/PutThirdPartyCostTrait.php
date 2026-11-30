<?php

namespace Sunaoka\Aws\Structures\AppMonetization\PutThirdPartyCost;

trait PutThirdPartyCostTrait
{
    /**
     * @param PutThirdPartyCostRequest $args
     * @return PutThirdPartyCostResponse
     */
    public function putThirdPartyCost(PutThirdPartyCostRequest $args)
    {
        $result = parent::putThirdPartyCost($args->toArray());
        return new PutThirdPartyCostResponse($result->toArray());
    }
}
