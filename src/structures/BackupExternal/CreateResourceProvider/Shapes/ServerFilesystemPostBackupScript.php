<?php

namespace Sunaoka\Aws\Structures\BackupExternal\CreateResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $ScriptParams
 * @property string $ScriptPath
 * @property int<1, max>|null $TimeoutInMinutes
 */
class ServerFilesystemPostBackupScript extends Shape
{
    /**
     * @param array{
     *     ScriptParams?: string|null,
     *     ScriptPath: string,
     *     TimeoutInMinutes?: int<1, max>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
