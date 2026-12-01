<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateApp;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property Shapes\AppUpdateSourceConfigRequest|null $SourceConfig
 * @property Shapes\AppUpdateWebConfigRequest|null $Web
 * @property Shapes\AppBackendRequest|null $Backend
 */
class UpdateAppRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     SourceConfig?: Shapes\AppUpdateSourceConfigRequest|null,
     *     Web?: Shapes\AppUpdateWebConfigRequest|null,
     *     Backend?: Shapes\AppBackendRequest|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
