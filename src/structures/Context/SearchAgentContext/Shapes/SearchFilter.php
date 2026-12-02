<?php

namespace Sunaoka\Aws\Structures\Context\SearchAgentContext\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property FilterAttribute|null $equalTo
 * @property FilterAttribute|null $notEqualTo
 * @property FilterAttribute|null $greaterThan
 * @property FilterAttribute|null $greaterThanOrEqualTo
 * @property FilterAttribute|null $lessThan
 * @property FilterAttribute|null $lessThanOrEqualTo
 * @property FilterAttribute|null $in
 * @property list<SearchFilter>|null $andAll
 */
class SearchFilter extends Shape
{
    /**
     * @param array{
     *     equalTo?: FilterAttribute|null,
     *     notEqualTo?: FilterAttribute|null,
     *     greaterThan?: FilterAttribute|null,
     *     greaterThanOrEqualTo?: FilterAttribute|null,
     *     lessThan?: FilterAttribute|null,
     *     lessThanOrEqualTo?: FilterAttribute|null,
     *     in?: FilterAttribute|null,
     *     andAll?: list<SearchFilter>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
