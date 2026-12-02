<?php

namespace Sunaoka\Aws\Structures\Continuum\CreateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property EnvironmentNetworkConfiguration|null $network
 * @property string|null $scanFrequency
 * @property 'ENABLED'|'DISABLED'|null $patchCreationPolicy
 * @property 'COMPREHENSIVE'|'FOCUSED'|null $focusMode
 * @property IssueBudget|null $issueBudget
 */
class EnvironmentConfiguration extends Shape
{
    /**
     * @param array{
     *     network?: EnvironmentNetworkConfiguration|null,
     *     scanFrequency?: string|null,
     *     patchCreationPolicy?: 'ENABLED'|'DISABLED'|null,
     *     focusMode?: 'COMPREHENSIVE'|'FOCUSED'|null,
     *     issueBudget?: IssueBudget|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
