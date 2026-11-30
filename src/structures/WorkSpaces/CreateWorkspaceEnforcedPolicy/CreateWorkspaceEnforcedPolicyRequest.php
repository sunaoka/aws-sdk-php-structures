<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\CreateWorkspaceEnforcedPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $Name
 * @property string $PolicyBody
 * @property list<Shapes\Tag>|null $Tags
 */
class CreateWorkspaceEnforcedPolicyRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     Name: string,
     *     PolicyBody: string,
     *     Tags?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
