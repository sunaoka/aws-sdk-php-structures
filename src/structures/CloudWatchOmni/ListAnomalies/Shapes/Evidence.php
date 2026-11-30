<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListAnomalies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property \Aws\Api\DateTimeResult|null $startedAt
 * @property \Aws\Api\DateTimeResult|null $endedAt
 * @property EvidenceMeasurement|null $measurement
 * @property string|null $detector
 * @property string|null $source
 * @property double|null $sampledFraction
 * @property list<TopContributor>|null $topContributors
 * @property int<0, max>|null $omittedContributors
 * @property list<TelemetrySample>|null $telemetrySamples
 * @property EvidenceDetails|null $signalDetails
 */
class Evidence extends Shape
{
    /**
     * @param array{
     *     startedAt?: \Aws\Api\DateTimeResult|null,
     *     endedAt?: \Aws\Api\DateTimeResult|null,
     *     measurement?: EvidenceMeasurement|null,
     *     detector?: string|null,
     *     source?: string|null,
     *     sampledFraction?: double|null,
     *     topContributors?: list<TopContributor>|null,
     *     omittedContributors?: int<0, max>|null,
     *     telemetrySamples?: list<TelemetrySample>|null,
     *     signalDetails?: EvidenceDetails|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
