<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetAppliance;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ApplianceArn
 */
class GetApplianceRequest extends Request
{
    /**
     * @param array{ApplianceArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
