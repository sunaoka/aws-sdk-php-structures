<?php

namespace Sunaoka\Aws\Structures\Athena\BatchGetNamedQuery\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Id
 * @property string|null $TargetQuery
 * @property 'SUCCEEDED'|'FAILED'|null $Status
 * @property 'NO_TRANSLATION_NEEDED'|'TRANSLATED_TO_TARGET_DIALECT'|'TRANSLATION_NEEDS_HUMAN_REVIEW'|null $Confidence
 * @property string|null $ResultSummary
 */
class NamedQueryCompatibilityResult extends Shape
{
    /**
     * @param array{
     *     Id?: string|null,
     *     TargetQuery?: string|null,
     *     Status?: 'SUCCEEDED'|'FAILED'|null,
     *     Confidence?: 'NO_TRANSLATION_NEEDED'|'TRANSLATED_TO_TARGET_DIALECT'|'TRANSLATION_NEEDS_HUMAN_REVIEW'|null,
     *     ResultSummary?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
