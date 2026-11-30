<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetAgentUpgradeSettings;

use Sunaoka\Aws\Structures\Response;

/**
 * @property bool $EnableAutoUpgrade
 * @property int<0, 23>|null $StartHourUtc
 * @property int<0, 23>|null $EndHourUtc
 */
class GetAgentUpgradeSettingsResponse extends Response
{
}
