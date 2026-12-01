<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateIntegrationConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $IntegrationName
 * @property string|null $IntegrationTypeId
 * @property Shapes\ResourceConfiguration|null $ResourceConfiguration
 * @property list<Shapes\IntegrationEnvironmentVariableInput>|null $EnvironmentVariables
 * @property list<string>|null $RemoveEnvironmentVariableKeys
 */
class UpdateIntegrationConfigurationRequest extends Request
{
    /**
     * @param array{
     *     IntegrationName: string,
     *     IntegrationTypeId?: string|null,
     *     ResourceConfiguration?: Shapes\ResourceConfiguration|null,
     *     EnvironmentVariables?: list<Shapes\IntegrationEnvironmentVariableInput>|null,
     *     RemoveEnvironmentVariableKeys?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
