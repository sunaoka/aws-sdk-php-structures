<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\StartAgenticAccountSetup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 */
class StartAgenticAccountSetupRequest extends Request
{
    /**
     * @param array{ClientToken?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
