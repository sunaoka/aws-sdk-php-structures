<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteIntegrationConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $IntegrationName
 */
class DeleteIntegrationConfigurationRequest extends Request
{
    /**
     * @param array{IntegrationName: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
