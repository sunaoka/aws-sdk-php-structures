<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\CreateTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property CertificateValidity $CertificateValidity
 * @property list<string>|null $SupersededTemplates
 * @property PrivateKeyAttributesV4 $PrivateKeyAttributes
 * @property PrivateKeyFlagsV4 $PrivateKeyFlags
 * @property EnrollmentFlagsV4 $EnrollmentFlags
 * @property SubjectNameFlagsV4 $SubjectNameFlags
 * @property GeneralFlagsV4 $GeneralFlags
 * @property 'SHA256'|'SHA384'|'SHA512'|null $HashAlgorithm
 * @property ExtensionsV4 $Extensions
 */
class TemplateV4 extends Shape
{
    /**
     * @param array{
     *     CertificateValidity: CertificateValidity,
     *     SupersededTemplates?: list<string>|null,
     *     PrivateKeyAttributes: PrivateKeyAttributesV4,
     *     PrivateKeyFlags: PrivateKeyFlagsV4,
     *     EnrollmentFlags: EnrollmentFlagsV4,
     *     SubjectNameFlags: SubjectNameFlagsV4,
     *     GeneralFlags: GeneralFlagsV4,
     *     HashAlgorithm?: 'SHA256'|'SHA384'|'SHA512'|null,
     *     Extensions: ExtensionsV4
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
