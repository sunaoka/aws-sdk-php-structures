<?php

namespace Sunaoka\Aws\Structures\Assurance\ListConnectionItems\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $account
 */
class GitHubConnectionKey extends Shape
{
    /**
     * @param array{account: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
