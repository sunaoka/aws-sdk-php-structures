<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetResourceTarget;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Arn
 */
class GetResourceTargetRequest extends Request
{
    /**
     * @param array{Arn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
