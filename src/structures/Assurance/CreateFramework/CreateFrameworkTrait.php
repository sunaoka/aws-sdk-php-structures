<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateFramework;

trait CreateFrameworkTrait
{
    /**
     * @param CreateFrameworkRequest $args
     * @return CreateFrameworkResponse
     */
    public function createFramework(CreateFrameworkRequest $args)
    {
        $result = parent::createFramework($args->toArray());
        return new CreateFrameworkResponse($result->toArray());
    }
}
