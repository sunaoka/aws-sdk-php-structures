<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetAgenticPersonaConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AgenticPersonaConfigurationId
 * @property 'NOT_FOUND' $ErrorCode
 * @property string $Message
 */
class AgenticPersonaConfigurationError extends Shape
{
    /**
     * @param array{
     *     AgenticPersonaConfigurationId: string,
     *     ErrorCode: 'NOT_FOUND',
     *     Message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
