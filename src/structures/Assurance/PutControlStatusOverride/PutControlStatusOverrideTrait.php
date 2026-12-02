<?php

namespace Sunaoka\Aws\Structures\Assurance\PutControlStatusOverride;

trait PutControlStatusOverrideTrait
{
    /**
     * @param PutControlStatusOverrideRequest $args
     * @return PutControlStatusOverrideResponse
     */
    public function putControlStatusOverride(PutControlStatusOverrideRequest $args)
    {
        $result = parent::putControlStatusOverride($args->toArray());
        return new PutControlStatusOverrideResponse($result->toArray());
    }
}
