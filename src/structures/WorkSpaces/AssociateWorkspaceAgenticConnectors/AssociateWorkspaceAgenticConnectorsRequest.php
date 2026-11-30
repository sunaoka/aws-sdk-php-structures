<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\AssociateWorkspaceAgenticConnectors;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkspaceId
 * @property list<string> $AgenticConnectorIds
 */
class AssociateWorkspaceAgenticConnectorsRequest extends Request
{
    /**
     * @param array{
     *     WorkspaceId: string,
     *     AgenticConnectorIds: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
