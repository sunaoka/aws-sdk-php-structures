<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteEnvironment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 */
class DeleteEnvironmentRequest extends Request
{
    /**
     * @param array{environmentArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
