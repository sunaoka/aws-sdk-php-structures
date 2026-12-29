<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\SetUsageLimit;

trait SetUsageLimitTrait
{
    /**
     * @param SetUsageLimitRequest $args
     * @return SetUsageLimitResponse
     */
    public function setUsageLimit(SetUsageLimitRequest $args)
    {
        $result = parent::setUsageLimit($args->toArray());
        return new SetUsageLimitResponse($result->toArray());
    }
}
