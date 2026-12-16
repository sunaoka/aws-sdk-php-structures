<?php

namespace Sunaoka\Aws\Structures\SecurityHub\UpdateSecurityHubV2;

trait UpdateSecurityHubV2Trait
{
    /**
     * @param UpdateSecurityHubV2Request $args
     * @return UpdateSecurityHubV2Response
     */
    public function updateSecurityHubV2(UpdateSecurityHubV2Request $args)
    {
        $result = parent::updateSecurityHubV2($args->toArray());
        return new UpdateSecurityHubV2Response($result->toArray());
    }
}
