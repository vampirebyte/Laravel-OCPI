<?php

namespace Ocpi\Models\Cpo\Dto;

/**
 * 2.2+: one meter reading signed by the meter, as the plain data and the
 * signed blob. Their content depends on the SignedData encoding method.
 */
class SignedValue
{
    public const NATURE_START = 'Start';

    public const NATURE_END = 'End';

    public const NATURE_INTERMEDIATE = 'Intermediate';

    /**
     * @param  string  $nature  Start, End or Intermediate - the event of the session the reading belongs to
     * @param  string  $plainData  the data the meter signed, as text
     * @param  string  $signedData  the signed blob, base64 encoded
     */
    public function __construct(
        public readonly string $nature,
        public readonly string $plainData,
        public readonly string $signedData,
    ) {}

    /**
     * @return array{nature: string, plain_data: string, signed_data: string}
     */
    public function toArray(): array
    {
        return [
            'nature' => $this->nature,
            'plain_data' => $this->plainData,
            'signed_data' => $this->signedData,
        ];
    }
}
