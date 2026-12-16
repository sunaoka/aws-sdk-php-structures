<?php

namespace Sunaoka\Aws\Structures\MarketplaceCatalog\ListEntities\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DataProductSort|null $DataProductSort
 * @property SaaSProductSort|null $SaaSProductSort
 * @property AmiProductSort|null $AmiProductSort
 * @property OfferSort|null $OfferSort
 * @property PrincipalOfferSort|null $PrincipalOfferSort
 * @property ContainerProductSort|null $ContainerProductSort
 * @property ResaleAuthorizationSort|null $ResaleAuthorizationSort
 * @property MachineLearningProductSort|null $MachineLearningProductSort
 * @property OfferSetSort|null $OfferSetSort
 * @property ExpressPrivateOfferConfigurationSort|null $ExpressPrivateOfferConfigurationSort
 * @property SubsidiaryAuthorizationSort|null $SubsidiaryAuthorizationSort
 */
class EntityTypeSort extends Shape
{
    /**
     * @param array{
     *     DataProductSort?: DataProductSort|null,
     *     SaaSProductSort?: SaaSProductSort|null,
     *     AmiProductSort?: AmiProductSort|null,
     *     OfferSort?: OfferSort|null,
     *     PrincipalOfferSort?: PrincipalOfferSort|null,
     *     ContainerProductSort?: ContainerProductSort|null,
     *     ResaleAuthorizationSort?: ResaleAuthorizationSort|null,
     *     MachineLearningProductSort?: MachineLearningProductSort|null,
     *     OfferSetSort?: OfferSetSort|null,
     *     ExpressPrivateOfferConfigurationSort?: ExpressPrivateOfferConfigurationSort|null,
     *     SubsidiaryAuthorizationSort?: SubsidiaryAuthorizationSort|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
