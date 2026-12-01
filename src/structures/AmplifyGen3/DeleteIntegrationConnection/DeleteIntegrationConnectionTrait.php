<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteIntegrationConnection;

trait DeleteIntegrationConnectionTrait
{
    /**
     * @param DeleteIntegrationConnectionRequest $args
     * @return DeleteIntegrationConnectionResponse
     */
    public function deleteIntegrationConnection(DeleteIntegrationConnectionRequest $args)
    {
        $result = parent::deleteIntegrationConnection($args->toArray());
        return new DeleteIntegrationConnectionResponse($result->toArray());
    }
}
