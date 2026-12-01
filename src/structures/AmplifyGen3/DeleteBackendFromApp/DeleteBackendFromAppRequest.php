<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteBackendFromApp;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 */
class DeleteBackendFromAppRequest extends Request
{
    /**
     * @param array{AppName: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
