<?php

namespace Sunaoka\Aws\Structures\BackupExternal\PutAgentUpgradeSettings;

trait PutAgentUpgradeSettingsTrait
{
    /**
     * @param PutAgentUpgradeSettingsRequest $args
     * @return PutAgentUpgradeSettingsResponse
     */
    public function putAgentUpgradeSettings(PutAgentUpgradeSettingsRequest $args)
    {
        $result = parent::putAgentUpgradeSettings($args->toArray());
        return new PutAgentUpgradeSettingsResponse($result->toArray());
    }
}
