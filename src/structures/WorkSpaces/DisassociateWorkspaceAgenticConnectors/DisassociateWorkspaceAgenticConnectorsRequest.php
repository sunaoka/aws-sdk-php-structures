<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DisassociateWorkspaceAgenticConnectors;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkspaceId
 * @property list<string> $AgenticConnectorIds
 */
class DisassociateWorkspaceAgenticConnectorsRequest extends Request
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
