<?php

namespace Sunaoka\Aws\Structures\Assurance\GetEnvironment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property Shapes\EnvironmentLookup $lookup
 */
class GetEnvironmentRequest extends Request
{
    /**
     * @param array{lookup: Shapes\EnvironmentLookup} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
