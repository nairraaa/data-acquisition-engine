<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class DomainService
{
    public function extract(string $domain)
    {
        $response = Http::get("https://rdap.org/domain/{$domain}");

        $data = $response->json();

        // Domain
        $domain = strtolower($data['ldhName']);

        // Status
        $status = $data['status'];

        // Nameservers
        $nameservers = [];

        foreach ($data['nameservers'] as $nameserver) {
            $nameservers[] = $nameserver['ldhName'];
        }

        // Events
        $registeredAt = null;
        $expiredAt = null;
        $lastUpdated = null;

        foreach ($data['events'] as $event) {

            if ($event['eventAction'] === 'registration') {
                $registeredAt = $event['eventDate'];
            }

            if ($event['eventAction'] === 'expiration') {
                $expiredAt = $event['eventDate'];
            }

            if ($event['eventAction'] === 'last changed') {
                $lastUpdated = $event['eventDate'];
            }
        }

        // Registrar
        $registrar = null;

        foreach ($data['entities'] as $entity) {

            if (in_array('registrar', $entity['roles'])) {

                foreach ($entity['vcardArray'][1] as $item) {

                    if ($item[0] === 'fn') {
                        $registrar = $item[3];
                    }

                }

            }

        }

        return [
            'domain' => $domain,
            'registrar' => $registrar,
            'registered_at' => $registeredAt,
            'expired_at' => $expiredAt,
            'last_updated' => $lastUpdated,
            'status' => $status,
            'nameservers' => $nameservers,
        ];
    }
}