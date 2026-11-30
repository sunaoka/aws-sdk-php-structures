<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetActivationCredentials;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ApplianceArn
 */
class GetActivationCredentialsRequest extends Request
{
    /**
     * @param array{ApplianceArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
