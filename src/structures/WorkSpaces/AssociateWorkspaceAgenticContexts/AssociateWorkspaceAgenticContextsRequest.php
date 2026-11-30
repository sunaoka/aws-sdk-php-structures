<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\AssociateWorkspaceAgenticContexts;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $WorkspaceId
 * @property list<string> $AgenticContextIds
 */
class AssociateWorkspaceAgenticContextsRequest extends Request
{
    /**
     * @param array{
     *     WorkspaceId: string,
     *     AgenticContextIds: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
