<?php

namespace Sunaoka\Aws\Structures\Continuum\GetSupplyChainManagedPolicy\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property string|null $description
 * @property list<Rule> $rules
 */
class SupplyChainPolicy extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     description?: string|null,
     *     rules: list<Rule>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
