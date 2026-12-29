<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ModifyWorkspaceIamProperties;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ResourceId
 * @property string|null $WorkspaceIamRoleArn
 * @property list<'WORKSPACE_IAM_ROLE_ARN'>|null $PropertiesToDelete
 */
class ModifyWorkspaceIamPropertiesRequest extends Request
{
    /**
     * @param array{
     *     ResourceId: string,
     *     WorkspaceIamRoleArn?: string|null,
     *     PropertiesToDelete?: list<'WORKSPACE_IAM_ROLE_ARN'>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
