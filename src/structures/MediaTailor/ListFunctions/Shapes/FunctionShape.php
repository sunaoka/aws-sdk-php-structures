<?php

namespace Sunaoka\Aws\Structures\MediaTailor\ListFunctions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $FunctionId
 * @property 'HTTP_REQUEST'|'AWS_SERVICE_REQUEST'|'CUSTOM_OUTPUT'|'CONCURRENT_EXECUTOR'|'SEQUENTIAL_EXECUTOR'|'VAST_REQUEST'|'HLS_TAG_PROCESSOR'|'DASH_NODE_PROCESSOR' $FunctionType
 * @property string|null $Description
 * @property HttpRequestConfiguration|null $HttpRequestConfiguration
 * @property AwsServiceRequestConfiguration|null $AwsServiceRequestConfiguration
 * @property CustomOutputConfiguration|null $CustomOutputConfiguration
 * @property ConcurrentExecutorConfiguration|null $ConcurrentExecutorConfiguration
 * @property SequentialExecutorConfiguration|null $SequentialExecutorConfiguration
 * @property VastRequestConfiguration|null $VastRequestConfiguration
 * @property HlsTagProcessorConfiguration|null $HlsTagProcessorConfiguration
 * @property DashNodeProcessorConfiguration|null $DashNodeProcessorConfiguration
 * @property array<string, string>|null $Tags
 * @property string|null $Arn
 */
class FunctionShape extends Shape
{
    /**
     * @param array{
     *     FunctionId: string,
     *     FunctionType: 'HTTP_REQUEST'|'AWS_SERVICE_REQUEST'|'CUSTOM_OUTPUT'|'CONCURRENT_EXECUTOR'|'SEQUENTIAL_EXECUTOR'|'VAST_REQUEST'|'HLS_TAG_PROCESSOR'|'DASH_NODE_PROCESSOR',
     *     Description?: string|null,
     *     HttpRequestConfiguration?: HttpRequestConfiguration|null,
     *     AwsServiceRequestConfiguration?: AwsServiceRequestConfiguration|null,
     *     CustomOutputConfiguration?: CustomOutputConfiguration|null,
     *     ConcurrentExecutorConfiguration?: ConcurrentExecutorConfiguration|null,
     *     SequentialExecutorConfiguration?: SequentialExecutorConfiguration|null,
     *     VastRequestConfiguration?: VastRequestConfiguration|null,
     *     HlsTagProcessorConfiguration?: HlsTagProcessorConfiguration|null,
     *     DashNodeProcessorConfiguration?: DashNodeProcessorConfiguration|null,
     *     Tags?: array<string, string>|null,
     *     Arn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
