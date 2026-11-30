<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\UpdateProfileEntry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $directory
 * @property list<string>|null $paths
 * @property 'READ_ONLY'|'READ_WRITE' $accessMode
 * @property 'PRIVATE'|'PUBLIC'|null $createMode
 */
class FileSystemCapability extends Shape
{
    /**
     * @param array{
     *     directory?: string|null,
     *     paths?: list<string>|null,
     *     accessMode: 'READ_ONLY'|'READ_WRITE',
     *     createMode?: 'PRIVATE'|'PUBLIC'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
