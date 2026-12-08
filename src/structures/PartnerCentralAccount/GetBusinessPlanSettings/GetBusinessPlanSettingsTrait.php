<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\GetBusinessPlanSettings;

trait GetBusinessPlanSettingsTrait
{
    /**
     * @param GetBusinessPlanSettingsRequest $args
     * @return GetBusinessPlanSettingsResponse
     */
    public function getBusinessPlanSettings(GetBusinessPlanSettingsRequest $args)
    {
        $result = parent::getBusinessPlanSettings($args->toArray());
        return new GetBusinessPlanSettingsResponse($result->toArray());
    }
}
