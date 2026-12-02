<?php

namespace Sunaoka\Aws\Structures\Assurance\DisableFramework;

trait DisableFrameworkTrait
{
    /**
     * @param DisableFrameworkRequest $args
     * @return DisableFrameworkResponse
     */
    public function disableFramework(DisableFrameworkRequest $args)
    {
        $result = parent::disableFramework($args->toArray());
        return new DisableFrameworkResponse($result->toArray());
    }
}
