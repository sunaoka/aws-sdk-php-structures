<?php

namespace Sunaoka\Aws\Structures\BackupExternal\DeleteNode;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ApplianceArn
 * @property string $NodeArn
 */
class DeleteNodeRequest extends Request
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
