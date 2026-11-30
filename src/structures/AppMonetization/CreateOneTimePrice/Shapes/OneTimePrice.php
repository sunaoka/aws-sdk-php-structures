<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateOneTimePrice\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $arn
 * @property string $appId
 * @property string $oneTimePriceId
 * @property OneTimePriceDefinition $definition
 * @property 'DRAFT'|'PUBLISHED'|null $stage
 */
class OneTimePrice extends Shape
{
    /**
     * @param array{
     *     arn?: string|null,
     *     appId: string,
     *     oneTimePriceId: string,
     *     definition: OneTimePriceDefinition,
     *     stage?: 'DRAFT'|'PUBLISHED'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
