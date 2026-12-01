<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\StartCacheRevalidation;

trait StartCacheRevalidationTrait
{
    /**
     * @param StartCacheRevalidationRequest $args
     * @return StartCacheRevalidationResponse
     */
    public function startCacheRevalidation(StartCacheRevalidationRequest $args)
    {
        $result = parent::startCacheRevalidation($args->toArray());
        return new StartCacheRevalidationResponse($result->toArray());
    }
}
