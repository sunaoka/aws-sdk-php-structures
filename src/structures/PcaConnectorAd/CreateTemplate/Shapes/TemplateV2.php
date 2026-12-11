<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\CreateTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property CertificateValidity $CertificateValidity
 * @property list<string>|null $SupersededTemplates
 * @property PrivateKeyAttributesV2 $PrivateKeyAttributes
 * @property PrivateKeyFlagsV2 $PrivateKeyFlags
 * @property EnrollmentFlagsV2 $EnrollmentFlags
 * @property SubjectNameFlagsV2 $SubjectNameFlags
 * @property GeneralFlagsV2 $GeneralFlags
 * @property ExtensionsV2 $Extensions
 */
class TemplateV2 extends Shape
{
    /**
     * @param array{
     *     CertificateValidity: CertificateValidity,
     *     SupersededTemplates?: list<string>|null,
     *     PrivateKeyAttributes: PrivateKeyAttributesV2,
     *     PrivateKeyFlags: PrivateKeyFlagsV2,
     *     EnrollmentFlags: EnrollmentFlagsV2,
     *     SubjectNameFlags: SubjectNameFlagsV2,
     *     GeneralFlags: GeneralFlagsV2,
     *     Extensions: ExtensionsV2
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
