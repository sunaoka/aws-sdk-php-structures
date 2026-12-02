<?php

namespace Sunaoka\Aws\Structures\Budgets\DescribeBudgetPerformanceHistory\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<Expression>|null $Or
 * @property list<Expression>|null $And
 * @property Expression|null $Not
 * @property ExpressionDimensionValues|null $Dimensions
 * @property IdentityCenterAttributeValues|null $IdentityCenterAttributes
 * @property TagValues|null $Tags
 * @property CostCategoryValues|null $CostCategories
 * @property ProductAttributeValues|null $ProductAttributes
 */
class Expression extends Shape
{
    /**
     * @param array{
     *     Or?: list<Expression>|null,
     *     And?: list<Expression>|null,
     *     Not?: Expression|null,
     *     Dimensions?: ExpressionDimensionValues|null,
     *     IdentityCenterAttributes?: IdentityCenterAttributeValues|null,
     *     Tags?: TagValues|null,
     *     CostCategories?: CostCategoryValues|null,
     *     ProductAttributes?: ProductAttributeValues|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
