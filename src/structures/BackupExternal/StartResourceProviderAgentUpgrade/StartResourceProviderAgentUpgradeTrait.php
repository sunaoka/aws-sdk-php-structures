<?php

namespace Sunaoka\Aws\Structures\BackupExternal\StartResourceProviderAgentUpgrade;

trait StartResourceProviderAgentUpgradeTrait
{
    /**
     * @param StartResourceProviderAgentUpgradeRequest $args
     * @return StartResourceProviderAgentUpgradeResponse
     */
    public function startResourceProviderAgentUpgrade(StartResourceProviderAgentUpgradeRequest $args)
    {
        $result = parent::startResourceProviderAgentUpgrade($args->toArray());
        return new StartResourceProviderAgentUpgradeResponse($result->toArray());
    }
}
