<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetAgenticPersonaConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<string> $AgenticPersonaConfigurationIds
 */
class BatchGetAgenticPersonaConfigurationRequest extends Request
{
    /**
     * @param array{AgenticPersonaConfigurationIds: list<string>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
