<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteFramework;

trait DeleteFrameworkTrait
{
    /**
     * @param DeleteFrameworkRequest $args
     * @return DeleteFrameworkResponse
     */
    public function deleteFramework(DeleteFrameworkRequest $args)
    {
        $result = parent::deleteFramework($args->toArray());
        return new DeleteFrameworkResponse($result->toArray());
    }
}
