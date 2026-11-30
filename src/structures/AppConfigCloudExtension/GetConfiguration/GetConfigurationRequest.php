<?php

namespace Sunaoka\Aws\Structures\AppConfigCloudExtension\GetConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $application
 * @property string $environment
 * @property string $configuration
 */
class GetConfigurationRequest extends Request
{
    /**
     * @param array{
     *     application: string,
     *     environment: string,
     *     configuration: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
