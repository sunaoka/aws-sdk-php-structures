<?php

namespace Sunaoka\Aws\Structures\AppConfigCloudExtension\GetFlag;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $application
 * @property string $environment
 * @property string $configuration
 * @property string $flag
 * @property array<string, string>|null $context
 */
class GetFlagRequest extends Request
{
    /**
     * @param array{
     *     application: string,
     *     environment: string,
     *     configuration: string,
     *     flag: string,
     *     context?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
