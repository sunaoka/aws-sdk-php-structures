<?php

namespace Sunaoka\Aws\Structures\AppMonetization\DeleteApp;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string|null $identifier
 * @property 'sandbox'|'live'|null $scope
 */
class DeleteAppRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     identifier?: string|null,
     *     scope?: 'sandbox'|'live'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
