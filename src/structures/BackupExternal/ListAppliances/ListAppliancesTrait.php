<?php

namespace Sunaoka\Aws\Structures\BackupExternal\ListAppliances;

trait ListAppliancesTrait
{
    /**
     * @param ListAppliancesRequest $args
     * @return ListAppliancesResponse
     */
    public function listAppliances(ListAppliancesRequest $args)
    {
        $result = parent::listAppliances($args->toArray());
        return new ListAppliancesResponse($result->toArray());
    }
}
