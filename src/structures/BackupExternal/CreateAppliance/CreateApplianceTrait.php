<?php

namespace Sunaoka\Aws\Structures\BackupExternal\CreateAppliance;

trait CreateApplianceTrait
{
    /**
     * @param CreateApplianceRequest $args
     * @return CreateApplianceResponse
     */
    public function createAppliance(CreateApplianceRequest $args)
    {
        $result = parent::createAppliance($args->toArray());
        return new CreateApplianceResponse($result->toArray());
    }
}
