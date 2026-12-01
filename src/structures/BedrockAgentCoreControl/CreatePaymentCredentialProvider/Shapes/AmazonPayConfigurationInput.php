<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\CreatePaymentCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $merchantId
 * @property string $storeId
 * @property string|null $authorizationToken
 * @property 'MANAGED'|'EXTERNAL'|null $authorizationTokenSource
 * @property SecretReference|null $authorizationTokenConfig
 * @property 'LIVE'|'SANDBOX' $environment
 * @property 'NA'|'EU' $amazonPayRegion
 */
class AmazonPayConfigurationInput extends Shape
{
    /**
     * @param array{
     *     merchantId: string,
     *     storeId: string,
     *     authorizationToken?: string|null,
     *     authorizationTokenSource?: 'MANAGED'|'EXTERNAL'|null,
     *     authorizationTokenConfig?: SecretReference|null,
     *     environment: 'LIVE'|'SANDBOX',
     *     amazonPayRegion: 'NA'|'EU'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
