<?php

namespace Sunaoka\Aws\Structures\BackupExternal\PutAgentUpgradeSettings;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ApplianceArn
 * @property bool $EnableAutoUpgrade
 * @property int<0, 23>|null $StartHourUtc
 * @property int<0, 23>|null $EndHourUtc
 */
class PutAgentUpgradeSettingsRequest extends Request
{
    /**
     * @param array{
     *     ApplianceArn: string,
     *     EnableAutoUpgrade: bool,
     *     StartHourUtc?: int<0, 23>|null,
     *     EndHourUtc?: int<0, 23>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
