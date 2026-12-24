<?php

namespace Sunaoka\Aws\Structures\MediaTailor\PutFunction;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $FunctionId
 * @property 'HTTP_REQUEST'|'AWS_SERVICE_REQUEST'|'CUSTOM_OUTPUT'|'CONCURRENT_EXECUTOR'|'SEQUENTIAL_EXECUTOR'|'VAST_REQUEST'|'HLS_TAG_PROCESSOR'|'DASH_NODE_PROCESSOR' $FunctionType
 * @property string|null $Description
 * @property Shapes\HttpRequestConfiguration|null $HttpRequestConfiguration
 * @property Shapes\AwsServiceRequestConfiguration|null $AwsServiceRequestConfiguration
 * @property Shapes\CustomOutputConfiguration|null $CustomOutputConfiguration
 * @property Shapes\ConcurrentExecutorConfiguration|null $ConcurrentExecutorConfiguration
 * @property Shapes\SequentialExecutorConfiguration|null $SequentialExecutorConfiguration
 * @property Shapes\VastRequestConfiguration|null $VastRequestConfiguration
 * @property Shapes\HlsTagProcessorConfiguration|null $HlsTagProcessorConfiguration
 * @property Shapes\DashNodeProcessorConfiguration|null $DashNodeProcessorConfiguration
 * @property array<string, string>|null $Tags
 */
class PutFunctionRequest extends Request
{
    /**
     * @param array{
     *     FunctionId: string,
     *     FunctionType: 'HTTP_REQUEST'|'AWS_SERVICE_REQUEST'|'CUSTOM_OUTPUT'|'CONCURRENT_EXECUTOR'|'SEQUENTIAL_EXECUTOR'|'VAST_REQUEST'|'HLS_TAG_PROCESSOR'|'DASH_NODE_PROCESSOR',
     *     Description?: string|null,
     *     HttpRequestConfiguration?: Shapes\HttpRequestConfiguration|null,
     *     AwsServiceRequestConfiguration?: Shapes\AwsServiceRequestConfiguration|null,
     *     CustomOutputConfiguration?: Shapes\CustomOutputConfiguration|null,
     *     ConcurrentExecutorConfiguration?: Shapes\ConcurrentExecutorConfiguration|null,
     *     SequentialExecutorConfiguration?: Shapes\SequentialExecutorConfiguration|null,
     *     VastRequestConfiguration?: Shapes\VastRequestConfiguration|null,
     *     HlsTagProcessorConfiguration?: Shapes\HlsTagProcessorConfiguration|null,
     *     DashNodeProcessorConfiguration?: Shapes\DashNodeProcessorConfiguration|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
