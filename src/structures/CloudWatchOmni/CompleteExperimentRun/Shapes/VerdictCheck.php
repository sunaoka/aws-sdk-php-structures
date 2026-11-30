<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CompleteExperimentRun\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property RunMetric $metric
 * @property GateBound|null $bound
 * @property double|null $observed
 * @property double|null $controlObserved
 * @property double|null $delta
 * @property bool $passed
 * @property bool $decisive
 * @property list<EvaluatorCount>|null $observedByEvaluator
 */
class VerdictCheck extends Shape
{
    /**
     * @param array{
     *     metric: RunMetric,
     *     bound?: GateBound|null,
     *     observed?: double|null,
     *     controlObserved?: double|null,
     *     delta?: double|null,
     *     passed: bool,
     *     decisive: bool,
     *     observedByEvaluator?: list<EvaluatorCount>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
