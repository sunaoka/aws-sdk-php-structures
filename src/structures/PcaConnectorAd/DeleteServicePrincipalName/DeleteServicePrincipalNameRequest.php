<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\DeleteServicePrincipalName;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DirectoryRegistrationArn
 * @property string $ConnectorArn
 */
class DeleteServicePrincipalNameRequest extends Request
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
