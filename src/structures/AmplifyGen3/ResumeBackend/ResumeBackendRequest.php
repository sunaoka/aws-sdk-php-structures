<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ResumeBackend;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 */
class ResumeBackendRequest extends Request
{
    /**
     * @param array{AppName: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
