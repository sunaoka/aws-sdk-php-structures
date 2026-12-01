<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListModelMonitorConfigs;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'SageMakerEndpoint'|'BedrockModel' $TargetType
 * @property string $TargetName
 * @property string|null $NextToken
 * @property int<1, 100>|null $MaxResults
 */
class ListModelMonitorConfigsRequest extends Request
{
    /**
     * @param array{
     *     TargetType: 'SageMakerEndpoint'|'BedrockModel',
     *     TargetName: string,
     *     NextToken?: string|null,
     *     MaxResults?: int<1, 100>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
