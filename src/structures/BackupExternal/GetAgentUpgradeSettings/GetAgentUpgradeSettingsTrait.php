<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetAgentUpgradeSettings;

trait GetAgentUpgradeSettingsTrait
{
    /**
     * @param GetAgentUpgradeSettingsRequest $args
     * @return GetAgentUpgradeSettingsResponse
     */
    public function getAgentUpgradeSettings(GetAgentUpgradeSettingsRequest $args)
    {
        $result = parent::getAgentUpgradeSettings($args->toArray());
        return new GetAgentUpgradeSettingsResponse($result->toArray());
    }
}
