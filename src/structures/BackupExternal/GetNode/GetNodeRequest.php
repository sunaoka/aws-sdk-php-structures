<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetNode;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ApplianceArn
 * @property string $NodeArn
 */
class GetNodeRequest extends Request
{
    /**
     * @param array{
     *     ApplianceArn: string,
     *     NodeArn: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
