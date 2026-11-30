<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\UpdateProfileEntry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $command
 * @property list<string>|null $args
 * @property int<1, 10>|null $timeoutInSeconds
 */
class ExecCapability extends Shape
{
    /**
     * @param array{
     *     command: string,
     *     args?: list<string>|null,
     *     timeoutInSeconds?: int<1, 10>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
