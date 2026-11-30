<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateCustomDomainAssociation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $workgroupName
 * @property string $customDomainName
 * @property string $customDomainCertificateArn
 */
class CreateCustomDomainAssociationRequest extends Request
{
    /**
     * @param array{
     *     workgroupName: string,
     *     customDomainName: string,
     *     customDomainCertificateArn: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
