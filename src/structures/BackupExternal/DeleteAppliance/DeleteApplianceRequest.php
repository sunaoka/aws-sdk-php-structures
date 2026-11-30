<?php

namespace Sunaoka\Aws\Structures\BackupExternal\DeleteAppliance;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ApplianceArn
 * @property bool|null $Force
 */
class DeleteApplianceRequest extends Request
{
    /**
     * @param array{
     *     ApplianceArn: string,
     *     Force?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
