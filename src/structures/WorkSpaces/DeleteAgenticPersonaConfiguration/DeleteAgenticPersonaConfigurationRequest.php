<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DeleteAgenticPersonaConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AgenticPersonaConfigurationId
 */
class DeleteAgenticPersonaConfigurationRequest extends Request
{
    /**
     * @param array{AgenticPersonaConfigurationId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
