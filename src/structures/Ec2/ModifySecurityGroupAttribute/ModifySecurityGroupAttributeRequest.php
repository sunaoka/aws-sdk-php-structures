<?php

namespace Sunaoka\Aws\Structures\Ec2\ModifySecurityGroupAttribute;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $GroupId
 * @property int|null $MaxRules
 * @property bool|null $DryRun
 */
class ModifySecurityGroupAttributeRequest extends Request
{
    /**
     * @param array{
     *     GroupId: string,
     *     MaxRules?: int|null,
     *     DryRun?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
