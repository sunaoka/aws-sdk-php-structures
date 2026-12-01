<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListIntegrationTypes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $Name
 * @property list<IntegrationEnvironmentVariableDescriptor> $EnvironmentVariables
 */
class IntegrationType extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Name: string,
     *     EnvironmentVariables: list<IntegrationEnvironmentVariableDescriptor>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
