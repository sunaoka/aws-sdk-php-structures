<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DisassociateWorkspaceModels;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkspaceId
 * @property list<string> $ModelIds
 */
class DisassociateWorkspaceModelsRequest extends Request
{
    /**
     * @param array{
     *     WorkspaceId: string,
     *     ModelIds: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
