<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetAgentDownload;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ApplianceArn
 * @property 'WINDOWS'|'LINUX_RPM'|'LINUX_SUSE_RPM'|'LINUX_DEB'|'LINUX_SCRIPT' $Platform
 */
class GetAgentDownloadRequest extends Request
{
    /**
     * @param array{
     *     ApplianceArn: string,
     *     Platform: 'WINDOWS'|'LINUX_RPM'|'LINUX_SUSE_RPM'|'LINUX_DEB'|'LINUX_SCRIPT'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
