<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateEnvironmentConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $tenantId
 * @property list<string> $sites
 */
class SharePointConnectionConfig extends Shape
{
    /**
     * @param array{
     *     tenantId?: string|null,
     *     sites: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
