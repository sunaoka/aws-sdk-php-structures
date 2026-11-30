<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property array<string, double> $appScores
 * @property array<string, double>|null $weights
 */
class FeatureScores extends Shape
{
    /**
     * @param array{
     *     appScores: array<string, double>,
     *     weights?: array<string, double>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
