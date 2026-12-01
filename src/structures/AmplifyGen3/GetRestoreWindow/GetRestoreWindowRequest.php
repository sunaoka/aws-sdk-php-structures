<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetRestoreWindow;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $BranchArn
 */
class GetRestoreWindowRequest extends Request
{
    /**
     * @param array{BranchArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
