<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListAgenticPersonaConfigurations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $Name
 * @property string|null $Description
 * @property 'SELF_MANAGED'|'AMAZON_MANAGED'|null $AgenticManagementMode
 */
class AgenticPersonaConfigurationSummary extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Name: string,
     *     Description?: string|null,
     *     AgenticManagementMode?: 'SELF_MANAGED'|'AMAZON_MANAGED'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
