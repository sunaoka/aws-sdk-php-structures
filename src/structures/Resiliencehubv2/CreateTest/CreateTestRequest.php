<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\CreateTest;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $serviceArn
 * @property string $testTemplateArn
 * @property Shapes\LoggingConfiguration|null $loggingConfiguration
 * @property list<Shapes\StopCondition>|null $stopConditions
 * @property string|null $roleName
 * @property array<string, list<string>>|null $parameters
 * @property string|null $testTemplateVersion
 */
class CreateTestRequest extends Request
{
    /**
     * @param array{
     *     serviceArn: string,
     *     testTemplateArn: string,
     *     loggingConfiguration?: Shapes\LoggingConfiguration|null,
     *     stopConditions?: list<Shapes\StopCondition>|null,
     *     roleName?: string|null,
     *     parameters?: array<string, list<string>>|null,
     *     testTemplateVersion?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
