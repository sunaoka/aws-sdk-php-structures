<?php

namespace Sunaoka\Aws\Structures\BackupExternal\DeleteAppliance;

trait DeleteApplianceTrait
{
    /**
     * @param DeleteApplianceRequest $args
     * @return DeleteApplianceResponse
     */
    public function deleteAppliance(DeleteApplianceRequest $args)
    {
        $result = parent::deleteAppliance($args->toArray());
        return new DeleteApplianceResponse($result->toArray());
    }
}
