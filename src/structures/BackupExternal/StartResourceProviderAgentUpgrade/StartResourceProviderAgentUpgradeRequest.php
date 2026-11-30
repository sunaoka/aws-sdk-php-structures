<?php

namespace Sunaoka\Aws\Structures\BackupExternal\StartResourceProviderAgentUpgrade;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Arn
 */
class StartResourceProviderAgentUpgradeRequest extends Request
{
    /**
     * @param array{Arn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
