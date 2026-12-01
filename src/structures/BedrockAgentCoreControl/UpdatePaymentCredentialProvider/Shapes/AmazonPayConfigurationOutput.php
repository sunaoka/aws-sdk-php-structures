<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\UpdatePaymentCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $merchantId
 * @property string $storeId
 * @property Secret $authorizationTokenArn
 * @property string|null $authorizationTokenJsonKey
 * @property 'MANAGED'|'EXTERNAL'|null $authorizationTokenSource
 * @property 'LIVE'|'SANDBOX' $environment
 * @property 'NA'|'EU'|null $amazonPayRegion
 */
class AmazonPayConfigurationOutput extends Shape
{
    /**
     * @param array{
     *     merchantId: string,
     *     storeId: string,
     *     authorizationTokenArn: Secret,
     *     authorizationTokenJsonKey?: string|null,
     *     authorizationTokenSource?: 'MANAGED'|'EXTERNAL'|null,
     *     environment: 'LIVE'|'SANDBOX',
     *     amazonPayRegion?: 'NA'|'EU'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
