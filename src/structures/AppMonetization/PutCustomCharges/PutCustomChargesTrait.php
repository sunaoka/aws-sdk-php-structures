<?php

namespace Sunaoka\Aws\Structures\AppMonetization\PutCustomCharges;

trait PutCustomChargesTrait
{
    /**
     * @param PutCustomChargesRequest $args
     * @return PutCustomChargesResponse
     */
    public function putCustomCharges(PutCustomChargesRequest $args)
    {
        $result = parent::putCustomCharges($args->toArray());
        return new PutCustomChargesResponse($result->toArray());
    }
}
