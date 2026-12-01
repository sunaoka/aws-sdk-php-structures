<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateIntegrationConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $IntegrationName
 * @property string $IntegrationTypeId
 * @property Shapes\ResourceConfiguration|null $ResourceConfiguration
 * @property array<string, string>|null $Tags
 * @property list<Shapes\IntegrationEnvironmentVariableInput>|null $EnvironmentVariables
 */
class CreateIntegrationConfigurationRequest extends Request
{
    /**
     * @param array{
     *     IntegrationName: string,
     *     IntegrationTypeId: string,
     *     ResourceConfiguration?: Shapes\ResourceConfiguration|null,
     *     Tags?: array<string, string>|null,
     *     EnvironmentVariables?: list<Shapes\IntegrationEnvironmentVariableInput>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
