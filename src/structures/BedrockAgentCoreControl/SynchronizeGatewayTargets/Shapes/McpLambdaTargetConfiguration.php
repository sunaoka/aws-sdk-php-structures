<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\SynchronizeGatewayTargets\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $lambdaArn
 * @property ToolSchema $toolSchema
 * @property 'JSON_NESTED'|'JSON_STRING'|null $propagatedHeadersEncoding
 */
class McpLambdaTargetConfiguration extends Shape
{
    /**
     * @param array{
     *     lambdaArn: string,
     *     toolSchema: ToolSchema,
     *     propagatedHeadersEncoding?: 'JSON_NESTED'|'JSON_STRING'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
