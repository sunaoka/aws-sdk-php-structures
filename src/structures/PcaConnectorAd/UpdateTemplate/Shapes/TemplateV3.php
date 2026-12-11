<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\UpdateTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property CertificateValidity $CertificateValidity
 * @property list<string>|null $SupersededTemplates
 * @property PrivateKeyAttributesV3 $PrivateKeyAttributes
 * @property PrivateKeyFlagsV3 $PrivateKeyFlags
 * @property EnrollmentFlagsV3 $EnrollmentFlags
 * @property SubjectNameFlagsV3 $SubjectNameFlags
 * @property GeneralFlagsV3 $GeneralFlags
 * @property 'SHA256'|'SHA384'|'SHA512' $HashAlgorithm
 * @property ExtensionsV3 $Extensions
 */
class TemplateV3 extends Shape
{
    /**
     * @param array{
     *     CertificateValidity: CertificateValidity,
     *     SupersededTemplates?: list<string>|null,
     *     PrivateKeyAttributes: PrivateKeyAttributesV3,
     *     PrivateKeyFlags: PrivateKeyFlagsV3,
     *     EnrollmentFlags: EnrollmentFlagsV3,
     *     SubjectNameFlags: SubjectNameFlagsV3,
     *     GeneralFlags: GeneralFlagsV3,
     *     HashAlgorithm: 'SHA256'|'SHA384'|'SHA512',
     *     Extensions: ExtensionsV3
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
