<?php

namespace Sunaoka\Aws\Structures\Ec2\ResetSecurityGroupAttribute;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $GroupId
 * @property 'maxRules' $Attribute
 * @property bool|null $DryRun
 */
class ResetSecurityGroupAttributeRequest extends Request
{
    /**
     * @param array{
     *     GroupId: string,
     *     Attribute: 'maxRules',
     *     DryRun?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
