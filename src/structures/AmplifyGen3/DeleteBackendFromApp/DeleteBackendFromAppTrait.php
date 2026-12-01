<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteBackendFromApp;

trait DeleteBackendFromAppTrait
{
    /**
     * @param DeleteBackendFromAppRequest $args
     * @return DeleteBackendFromAppResponse
     */
    public function deleteBackendFromApp(DeleteBackendFromAppRequest $args)
    {
        $result = parent::deleteBackendFromApp($args->toArray());
        return new DeleteBackendFromAppResponse($result->toArray());
    }
}
