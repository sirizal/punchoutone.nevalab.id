<?php

namespace App\Services\Coupa;

use App\Models\PunchoutConnection;
use App\Support\Cxml\Credential;
use Illuminate\Support\Collection;
use RuntimeException;

final class CoupaConnectionResolver
{
    /**
     * Resolve the active connection for a deployment mode. When From/To
     * credentials are supplied, only a connection with matching buyer and
     * supplier identities is accepted.
     *
     * cXML makes `deploymentMode` optional and Coupa sometimes omits it, so
     * the mode is only used to narrow candidates when it is present. The
     * credentials are the authoritative discriminator.
     */
    public function resolve(
        ?string $deploymentMode = null,
        ?Credential $from = null,
        ?Credential $to = null,
    ): ?PunchoutConnection {
        $candidates = $this->candidates($deploymentMode);

        if ($candidates->isEmpty()) {
            return null;
        }

        if ($from === null || $to === null) {
            return $candidates->first();
        }

        return $candidates->first(
            fn (PunchoutConnection $connection): bool => $from->matches($connection->buyer_domain, $connection->buyer_identity)
                && $to->matches($connection->supplier_domain, $connection->supplier_identity)
        );
    }

    public function resolveOrFail(?string $deploymentMode = null): PunchoutConnection
    {
        $connection = $this->resolve($deploymentMode ?? (string) config('coupa.deployment_mode', 'test'));

        if ($connection === null) {
            throw new RuntimeException('Koneksi Coupa aktif belum dikonfigurasi.');
        }

        return $connection;
    }

    /**
     * @return Collection<int, PunchoutConnection>
     */
    private function candidates(?string $deploymentMode): Collection
    {
        $query = PunchoutConnection::query()->active()->latest('id');

        if (blank($deploymentMode)) {
            return $query->get();
        }

        $preferred = (clone $query)->where('environment', $deploymentMode)->get();

        return $preferred->isNotEmpty() ? $preferred : $query->get();
    }
}
