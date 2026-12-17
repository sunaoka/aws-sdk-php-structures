<?php

namespace Sunaoka\Aws\Structures\SesV2\GetHealth;

trait GetHealthTrait
{
    /**
     * @param GetHealthRequest $args
     * @return GetHealthResponse
     */
    public function getHealth(GetHealthRequest $args)
    {
        $result = parent::getHealth($args->toArray());
        return new GetHealthResponse($result->toArray());
    }
}
