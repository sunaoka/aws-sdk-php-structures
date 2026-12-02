<?php

namespace Sunaoka\Aws\Structures\Assurance\GetFramework;

trait GetFrameworkTrait
{
    /**
     * @param GetFrameworkRequest $args
     * @return GetFrameworkResponse
     */
    public function getFramework(GetFrameworkRequest $args)
    {
        $result = parent::getFramework($args->toArray());
        return new GetFrameworkResponse($result->toArray());
    }
}
