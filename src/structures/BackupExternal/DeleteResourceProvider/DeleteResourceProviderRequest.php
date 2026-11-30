<?php

namespace Sunaoka\Aws\Structures\BackupExternal\DeleteResourceProvider;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Arn
 */
class DeleteResourceProviderRequest extends Request
{
    /**
     * @param array{Arn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
