<?php

namespace Sunaoka\Aws\Structures\SesV2\ListContacts\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ContactAttributeStringExpression|null $StringExpression
 * @property ContactAttributeNumberExpression|null $NumberExpression
 * @property ContactAttributeBooleanExpression|null $BooleanExpression
 * @property ContactAttributeDateExpression|null $DateExpression
 * @property ContactAttributeExistenceExpression|null $ExistenceExpression
 */
class ContactAttributeExpression extends Shape
{
    /**
     * @param array{
     *     StringExpression?: ContactAttributeStringExpression|null,
     *     NumberExpression?: ContactAttributeNumberExpression|null,
     *     BooleanExpression?: ContactAttributeBooleanExpression|null,
     *     DateExpression?: ContactAttributeDateExpression|null,
     *     ExistenceExpression?: ContactAttributeExistenceExpression|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
