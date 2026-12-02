<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteControl;

trait DeleteControlTrait
{
    /**
     * @param DeleteControlRequest $args
     * @return DeleteControlResponse
     */
    public function deleteControl(DeleteControlRequest $args)
    {
        $result = parent::deleteControl($args->toArray());
        return new DeleteControlResponse($result->toArray());
    }
}
