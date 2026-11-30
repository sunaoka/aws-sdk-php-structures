<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\AssociateWorkspaceModels;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkspaceId
 * @property list<string> $ModelIds
 */
class AssociateWorkspaceModelsRequest extends Request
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
