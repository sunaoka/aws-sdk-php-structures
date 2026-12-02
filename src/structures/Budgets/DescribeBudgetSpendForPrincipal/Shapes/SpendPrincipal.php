<?php

namespace Sunaoka\Aws\Structures\Budgets\DescribeBudgetSpendForPrincipal\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'IDENTITY_CENTER_USER'|'IAM_PRINCIPAL' $Type
 * @property string $Id
 */
class SpendPrincipal extends Shape
{
    /**
     * @param array{
     *     Type: 'IDENTITY_CENTER_USER'|'IAM_PRINCIPAL',
     *     Id: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
