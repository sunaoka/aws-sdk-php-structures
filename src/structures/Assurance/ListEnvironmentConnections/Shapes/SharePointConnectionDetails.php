<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEnvironmentConnections\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $tenantId
 * @property string|null $siteUrl
 * @property list<string>|null $sites
 */
class SharePointConnectionDetails extends Shape
{
    /**
     * @param array{
     *     tenantId: string,
     *     siteUrl?: string|null,
     *     sites?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
