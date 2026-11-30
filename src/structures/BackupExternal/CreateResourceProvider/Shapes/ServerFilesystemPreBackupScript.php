<?php

namespace Sunaoka\Aws\Structures\BackupExternal\CreateResourceProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool $ContinueBackupOnScriptFailure
 * @property string|null $ScriptParams
 * @property string $ScriptPath
 * @property int<1, max>|null $TimeoutInMinutes
 */
class ServerFilesystemPreBackupScript extends Shape
{
    /**
     * @param array{
     *     ContinueBackupOnScriptFailure: bool,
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
