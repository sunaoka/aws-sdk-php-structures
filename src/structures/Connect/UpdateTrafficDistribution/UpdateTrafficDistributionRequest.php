<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateTrafficDistribution;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Id
 * @property Shapes\TelephonyConfig|null $TelephonyConfig
 * @property Shapes\SignInConfig|null $SignInConfig
 * @property Shapes\AgentConfig|null $AgentConfig
 * @property Shapes\ChannelsConfig|null $ChannelsConfig
 */
class UpdateTrafficDistributionRequest extends Request
{
    /**
     * @param array{
     *     Id: string,
     *     TelephonyConfig?: Shapes\TelephonyConfig|null,
     *     SignInConfig?: Shapes\SignInConfig|null,
     *     AgentConfig?: Shapes\AgentConfig|null,
     *     ChannelsConfig?: Shapes\ChannelsConfig|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
