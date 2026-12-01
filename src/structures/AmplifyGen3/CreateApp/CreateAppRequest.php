<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateApp;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property Shapes\AppSourceConfigRequest|null $SourceConfig
 * @property Shapes\AppWebConfigRequest|null $Web
 * @property Shapes\AppBackendRequest|null $Backend
 * @property list<Shapes\DefaultEnvironmentConfiguration> $DefaultEnvironmentsConfiguration
 * @property array<string, string>|null $Tags
 */
class CreateAppRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     SourceConfig?: Shapes\AppSourceConfigRequest|null,
     *     Web?: Shapes\AppWebConfigRequest|null,
     *     Backend?: Shapes\AppBackendRequest|null,
     *     DefaultEnvironmentsConfiguration: list<Shapes\DefaultEnvironmentConfiguration>,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
