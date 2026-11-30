<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetAppliance;

trait GetApplianceTrait
{
    /**
     * @param GetApplianceRequest $args
     * @return GetApplianceResponse
     */
    public function getAppliance(GetApplianceRequest $args)
    {
        $result = parent::getAppliance($args->toArray());
        return new GetApplianceResponse($result->toArray());
    }
}
