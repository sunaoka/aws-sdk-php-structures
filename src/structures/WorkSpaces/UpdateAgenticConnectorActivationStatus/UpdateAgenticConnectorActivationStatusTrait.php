<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\UpdateAgenticConnectorActivationStatus;

trait UpdateAgenticConnectorActivationStatusTrait
{
    /**
     * @param UpdateAgenticConnectorActivationStatusRequest $args
     * @return UpdateAgenticConnectorActivationStatusResponse
     */
    public function updateAgenticConnectorActivationStatus(UpdateAgenticConnectorActivationStatusRequest $args)
    {
        $result = parent::updateAgenticConnectorActivationStatus($args->toArray());
        return new UpdateAgenticConnectorActivationStatusResponse($result->toArray());
    }
}
