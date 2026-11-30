<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\UpdateProfileEntry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property FileSystemCapability|null $filesystem
 * @property AwsServiceCapability|null $aws
 * @property ExecCapability|null $exec
 */
class CapabilityDefinition extends Shape
{
    /**
     * @param array{
     *     filesystem?: FileSystemCapability|null,
     *     aws?: AwsServiceCapability|null,
     *     exec?: ExecCapability|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
