<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\UpdateEvaluator\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $modelId
 * @property InferenceConfiguration|null $inferenceConfig
 * @property AdditionalModelRequestFields|null $additionalModelRequestFields
 * @property PromptCachingConfiguration|null $promptCachingConfig
 */
class BedrockEvaluatorModelConfig extends Shape
{
    /**
     * @param array{
     *     modelId: string,
     *     inferenceConfig?: InferenceConfiguration|null,
     *     additionalModelRequestFields?: AdditionalModelRequestFields|null,
     *     promptCachingConfig?: PromptCachingConfiguration|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
