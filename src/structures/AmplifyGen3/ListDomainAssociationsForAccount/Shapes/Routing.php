<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListDomainAssociationsForAccount\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AliasRouting|null $alias
 * @property RedirectRouting|null $redirect
 */
class Routing extends Shape
{
    /**
     * @param array{
     *     alias?: AliasRouting|null,
     *     redirect?: RedirectRouting|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
