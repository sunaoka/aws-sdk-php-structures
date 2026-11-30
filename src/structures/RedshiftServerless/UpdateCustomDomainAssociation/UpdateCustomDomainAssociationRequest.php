<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\UpdateCustomDomainAssociation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $workgroupName
 * @property string $customDomainName
 * @property string $customDomainCertificateArn
 */
class UpdateCustomDomainAssociationRequest extends Request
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
