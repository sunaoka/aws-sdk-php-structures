<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'FILE'|'INLINE' $source
 * @property string|null $name
 * @property list<CaseCriterion>|null $caseCriteria
 * @property list<RunGate> $gates
 * @property string|null $contentHash
 */
class ExperimentRule extends Shape
{
    /**
     * @param array{
     *     source: 'FILE'|'INLINE',
     *     name?: string|null,
     *     caseCriteria?: list<CaseCriterion>|null,
     *     gates: list<RunGate>,
     *     contentHash?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
