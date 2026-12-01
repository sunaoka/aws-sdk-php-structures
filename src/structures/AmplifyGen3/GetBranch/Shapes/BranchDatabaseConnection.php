<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetBranch\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Host
 * @property int $Port
 * @property string $Username
 * @property string $DatabaseName
 */
class BranchDatabaseConnection extends Shape
{
    /**
     * @param array{
     *     Host: string,
     *     Port: int,
     *     Username: string,
     *     DatabaseName: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
