<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetAgentUpgradeSettings;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ApplianceArn
 */
class GetAgentUpgradeSettingsRequest extends Request
{
    /**
     * @param array{ApplianceArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
