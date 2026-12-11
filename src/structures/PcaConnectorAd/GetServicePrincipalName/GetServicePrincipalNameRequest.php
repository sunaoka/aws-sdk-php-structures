<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\GetServicePrincipalName;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DirectoryRegistrationArn
 * @property string $ConnectorArn
 */
class GetServicePrincipalNameRequest extends Request
{
    /**
     * @param array{
     *     DirectoryRegistrationArn: string,
     *     ConnectorArn: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
