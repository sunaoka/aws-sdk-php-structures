<?php

namespace Sunaoka\Aws\Structures\Assurance\EnableFramework;

trait EnableFrameworkTrait
{
    /**
     * @param EnableFrameworkRequest $args
     * @return EnableFrameworkResponse
     */
    public function enableFramework(EnableFrameworkRequest $args)
    {
        $result = parent::enableFramework($args->toArray());
        return new EnableFrameworkResponse($result->toArray());
    }
}
