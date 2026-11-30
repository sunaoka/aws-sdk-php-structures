<?php

namespace Sunaoka\Aws\Structures\BackupExternal\UpdateAppliance;

trait UpdateApplianceTrait
{
    /**
     * @param UpdateApplianceRequest $args
     * @return UpdateApplianceResponse
     */
    public function updateAppliance(UpdateApplianceRequest $args)
    {
        $result = parent::updateAppliance($args->toArray());
        return new UpdateApplianceResponse($result->toArray());
    }
}
