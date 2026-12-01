<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteApp;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 */
class DeleteAppRequest extends Request
{
    /**
     * @param array{AppName: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
