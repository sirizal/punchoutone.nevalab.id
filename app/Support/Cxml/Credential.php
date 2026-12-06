<?php

namespace App\Support\Cxml;

final class Credential
{
    public function __construct(
        public readonly string $domain,
        public readonly string $identity,
    ) {}

    /**
     * Compare this credential with a stored domain/identity pair.
     *
     * Coupa sends the buyer/supplier code in the `domain` attribute and the
     * actual domain (for example "DUNS") as the Identity, which is the
     * opposite of the usual cXML convention. Some integrations (and our
     * simulator) use the conventional orientation. Both are accepted, and
     * comparisons ignore case.
     */
    public function matches(string $domain, string $identity): bool
    {
        $actualDomain = mb_strtolower($this->domain);
        $actualIdentity = mb_strtolower($this->identity);
        $expectedDomain = mb_strtolower($domain);
        $expectedIdentity = mb_strtolower($identity);

        return ($actualDomain === $expectedDomain && $actualIdentity === $expectedIdentity)
            || ($actualDomain === $expectedIdentity && $actualIdentity === $expectedDomain);
    }
}
