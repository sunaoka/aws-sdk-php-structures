<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateControl;

trait CreateControlTrait
{
    /**
     * @param CreateControlRequest $args
     * @return CreateControlResponse
     */
    public function createControl(CreateControlRequest $args)
    {
        $result = parent::createControl($args->toArray());
        return new CreateControlResponse($result->toArray());
    }
}
