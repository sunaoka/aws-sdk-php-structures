<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateEnvironmentConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $account
 */
class GitHubConnectionConfig extends Shape
{
    /**
     * @param array{account?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
