<?php

namespace Sunaoka\Aws\Structures\Rds\ModifyDataGroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DataGroupIdentifier
 * @property bool|null $EnableEndpoint
 * @property string|null $DataGroupEndpointName
 */
class ModifyDataGroupRequest extends Request
{
    /**
     * @param array{
     *     DataGroupIdentifier: string,
     *     EnableEndpoint?: bool|null,
     *     DataGroupEndpointName?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
