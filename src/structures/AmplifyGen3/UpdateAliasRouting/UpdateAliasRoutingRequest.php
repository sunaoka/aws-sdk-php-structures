<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateAliasRouting;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property string $AliasName
 * @property list<Shapes\RoutingConfigEntry> $RoutingConfig
 * @property Shapes\GradualRolloutConfig|null $GradualRolloutConfig
 */
class UpdateAliasRoutingRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     EnvironmentName: string,
     *     AliasName: string,
     *     RoutingConfig: list<Shapes\RoutingConfigEntry>,
     *     GradualRolloutConfig?: Shapes\GradualRolloutConfig|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
