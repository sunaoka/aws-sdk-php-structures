<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEnvironmentConnections\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $account
 */
class GitHubConnectionDetails extends Shape
{
    /**
     * @param array{account: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
