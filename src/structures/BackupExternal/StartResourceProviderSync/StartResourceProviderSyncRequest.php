<?php

namespace Sunaoka\Aws\Structures\BackupExternal\StartResourceProviderSync;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Arn
 */
class StartResourceProviderSyncRequest extends Request
{
    /**
     * @param array{Arn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
