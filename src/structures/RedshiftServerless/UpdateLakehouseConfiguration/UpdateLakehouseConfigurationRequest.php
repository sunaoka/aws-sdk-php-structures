<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\UpdateLakehouseConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $namespaceName
 * @property 'Register'|'Deregister'|null $lakehouseRegistration
 * @property string|null $catalogName
 * @property 'Associate'|'Disassociate'|null $lakehouseIdcRegistration
 * @property string|null $lakehouseIdcApplicationArn
 * @property bool|null $dryRun
 */
class UpdateLakehouseConfigurationRequest extends Request
{
    /**
     * @param array{
     *     namespaceName: string,
     *     lakehouseRegistration?: 'Register'|'Deregister'|null,
     *     catalogName?: string|null,
     *     lakehouseIdcRegistration?: 'Associate'|'Disassociate'|null,
     *     lakehouseIdcApplicationArn?: string|null,
     *     dryRun?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
