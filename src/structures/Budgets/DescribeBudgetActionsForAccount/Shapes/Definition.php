<?php

namespace Sunaoka\Aws\Structures\Budgets\DescribeBudgetActionsForAccount\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property IamActionDefinition|null $IamActionDefinition
 * @property ScpActionDefinition|null $ScpActionDefinition
 * @property SsmActionDefinition|null $SsmActionDefinition
 * @property BlockServiceActionDefinition|null $BlockServiceActionDefinition
 */
class Definition extends Shape
{
    /**
     * @param array{
     *     IamActionDefinition?: IamActionDefinition|null,
     *     ScpActionDefinition?: ScpActionDefinition|null,
     *     SsmActionDefinition?: SsmActionDefinition|null,
     *     BlockServiceActionDefinition?: BlockServiceActionDefinition|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
