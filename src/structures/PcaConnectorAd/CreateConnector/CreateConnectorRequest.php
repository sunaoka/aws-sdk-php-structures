<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\CreateConnector;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DirectoryId
 * @property string $CertificateAuthorityArn
 * @property Shapes\VpcInformation $VpcInformation
 * @property string|null $ClientToken
 * @property array<string, string>|null $Tags
 */
class CreateConnectorRequest extends Request
{
    /**
     * @param array{
     *     DirectoryId: string,
     *     CertificateAuthorityArn: string,
     *     VpcInformation: Shapes\VpcInformation,
     *     ClientToken?: string|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
