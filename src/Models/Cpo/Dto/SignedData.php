<?php

namespace Ocpi\Models\Cpo\Dto;

use Ocpi\Support\Payload;

/**
 * 2.2+: the meter readings of a CDR signed by the meter (German Eichrecht),
 * so the eMSP and the driver can check them.
 */
class SignedData
{
    /**
     * @param  string  $encodingMethod  e.g. OCMF, Alfen Eichrecht, EDL40 E-Mobility Extension
     * @param  SignedValue[]  $signedValues  at least one
     * @param  string|null  $publicKey  the meter's public key, base64 encoded
     * @param  string|null  $url  where the driver can check the signed data
     */
    public function __construct(
        public readonly string $encodingMethod,
        public readonly array $signedValues,
        public readonly ?int $encodingMethodVersion = null,
        public readonly ?string $publicKey = null,
        public readonly ?string $url = null,
    ) {}

    public function toArray(): array
    {
        $signedValues = [];
        foreach ($this->signedValues as $signedValue) {
            $signedValues[] = $signedValue->toArray();
        }

        return Payload::withoutNulls([
            'encoding_method' => $this->encodingMethod,
            'encoding_method_version' => $this->encodingMethodVersion,
            'public_key' => $this->publicKey,
            'signed_values' => $signedValues,
            'url' => $this->url,
        ]);
    }
}
