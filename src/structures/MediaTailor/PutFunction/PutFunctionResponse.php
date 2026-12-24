<?php

namespace Sunaoka\Aws\Structures\MediaTailor\PutFunction;

use Sunaoka\Aws\Structures\Response;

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
 * @property string|null $Arn
 */
class PutFunctionResponse extends Response
{
}
