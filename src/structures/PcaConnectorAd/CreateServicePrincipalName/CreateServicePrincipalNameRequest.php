<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\CreateServicePrincipalName;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DirectoryRegistrationArn
 * @property string $ConnectorArn
 * @property string|null $ClientToken
 */
class CreateServicePrincipalNameRequest extends Request
{
    /**
     * @param array{
     *     DirectoryRegistrationArn: string,
     *     ConnectorArn: string,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
