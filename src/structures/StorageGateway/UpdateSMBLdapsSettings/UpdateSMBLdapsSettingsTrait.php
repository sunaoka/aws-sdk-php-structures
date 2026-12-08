<?php

namespace Sunaoka\Aws\Structures\StorageGateway\UpdateSMBLdapsSettings;

trait UpdateSMBLdapsSettingsTrait
{
    /**
     * @param UpdateSMBLdapsSettingsRequest $args
     * @return UpdateSMBLdapsSettingsResponse
     */
    public function updateSMBLdapsSettings(UpdateSMBLdapsSettingsRequest $args)
    {
        $result = parent::updateSMBLdapsSettings($args->toArray());
        return new UpdateSMBLdapsSettingsResponse($result->toArray());
    }
}
