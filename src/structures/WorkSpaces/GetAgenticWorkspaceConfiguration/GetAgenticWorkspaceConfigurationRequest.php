<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\GetAgenticWorkspaceConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkspaceId
 */
class GetAgenticWorkspaceConfigurationRequest extends Request
{
    /**
     * @param array{WorkspaceId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
