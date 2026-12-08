<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\PutBusinessPlanSettings;

trait PutBusinessPlanSettingsTrait
{
    /**
     * @param PutBusinessPlanSettingsRequest $args
     * @return PutBusinessPlanSettingsResponse
     */
    public function putBusinessPlanSettings(PutBusinessPlanSettingsRequest $args)
    {
        $result = parent::putBusinessPlanSettings($args->toArray());
        return new PutBusinessPlanSettingsResponse($result->toArray());
    }
}
