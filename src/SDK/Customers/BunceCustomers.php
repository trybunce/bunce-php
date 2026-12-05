<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Customers;

use trybunce\Bunce\SDK\BunceClient;

/**
 * Access the Bunce customers API.
 */
class BunceCustomers
{
    public function __construct(protected readonly BunceClient $client)
    {
    }
    /**
     * Requires first_name, last_name, phone_no, and at least one of customer_id or email.
     * The returned customer includes customer_id, first_name, last_name, email and phone_no.
     *
     * @param  array{customer_id?: ?string, email?: ?string, first_name?: string, last_name?: string, phone_no?: string, devices?: list<array{device_type: string, device_token: string}>|null}  $customer
     * @return array<string, mixed>
     */
    public function create(array $customer): array
    {
        $response = $this->client->post('/customers', $customer);
        /** @var array<string, mixed> $data */
        $data = $response['data'];

        return $data;
    }

    /**
     * Each customer requires first_name, last_name, phone_no, and a customer_id or email.
     * Each returned customer includes customer_id, first_name, last_name, email and phone_no.
     *
     * @param  list<array{customer_id?: ?string, email?: ?string, first_name?: string, last_name?: string, phone_no?: string, devices?: list<array{device_type: string, device_token: string}>|null}>  $customers
     * @return list<array<string, mixed>>
     */
    public function bulkCreate(array $customers): array
    {
        $response = $this->client->post('/customers/bulk', ['customers' => $customers]);
        /** @var list<array<string, mixed>> $data */
        $data = $response['data'];

        return $data;
    }

    /**
     * Returns customer fields such as customer_id, first_name, last_name, email and phone_no.
     *
     * @return array<string, mixed>
     */
    public function get(string $customerId): array
    {
        $response = $this->client->get('/customers/' . BunceClient::pathSegment($customerId, 'customer ID'));
        /** @var array<string, mixed> $data */
        $data = $response['data'];

        return $data;
    }

    /**
     * @param  array{email?: ?string, first_name?: string, last_name?: string, phone_no?: string, devices?: list<array{device_type: string, device_token: string}>|null}  $customer
     */
    public function update(string $customerId, array $customer): bool
    {
        $response = $this->client->put('/customers/' . BunceClient::pathSegment($customerId, 'customer ID'), $customer);

        return ($response['success'] ?? false) === true;
    }

    /**
     * Each returned customer includes customer_id, first_name, last_name, email and phone_no.
     *
     * @param  list<array{customer_id: string, email?: ?string, first_name?: string, last_name?: string, phone_no?: string, devices?: list<array{device_type: string, device_token: string}>|null}>  $customers
     * @return list<array<string, mixed>>
     */
    public function bulkUpdate(array $customers): array
    {
        $response = $this->client->put('/customers/bulk-update', ['customers' => $customers]);
        /** @var list<array<string, mixed>> $data */
        $data = $response['data'];

        return $data;
    }

    /**
     * Each returned device includes device_id, device_type, token and created_at.
     *
     * @param  list<array{device_type: string, device_token: string}>  $devices
     * @return list<array<string, mixed>>
     */
    public function createDevices(string $customerId, array $devices): array
    {
        $response = $this->client->post('/customers/' . BunceClient::pathSegment($customerId, 'customer ID') . '/devices', ['devices' => $devices]);
        /** @var list<array<string, mixed>> $data */
        $data = $response['data'];

        return $data;
    }

    /**
     * Each returned device includes device_id, device_type, token and created_at.
     *
     * @return list<array<string, mixed>>
     */
    public function getDevices(string $customerId): array
    {
        $response = $this->client->get('/customers/' . BunceClient::pathSegment($customerId, 'customer ID') . '/devices');
        /** @var list<array<string, mixed>> $data */
        $data = $response['data'];

        return $data;
    }

    /**
     * Returns a device with device_id, device_type, token and created_at.
     *
     * @param  array{current_device_token: string, device_type?: ?string, device_token?: ?string}  $device
     * @return array<string, mixed>
     */
    public function updateDevice(string $customerId, array $device): array
    {
        $response = $this->client->patch('/customers/' . BunceClient::pathSegment($customerId, 'customer ID') . '/devices', $device);
        /** @var array<string, mixed> $data */
        $data = $response['data'];

        return $data;
    }

    /**
     * Each page item is a customer with fields such as customer_id, first_name, last_name, email and phone_no.
     *
     * @param  array{per_page?: int, cursor?: string, customer_ids?: string|list<string>, emails?: string|list<string>}  $query
     */
    public function list(array $query = []): \trybunce\Bunce\SDK\BuncePaginatedResult
    {
        if (isset($query['customer_ids']) && is_array($query['customer_ids'])) {
            $query['customer_ids'] = implode(',', $query['customer_ids']);
        }

        if (isset($query['emails']) && is_array($query['emails'])) {
            $query['emails'] = implode(',', $query['emails']);
        }

        return \trybunce\Bunce\SDK\BuncePaginatedResult::fromResponse($this->client->get('/customers', $query));
    }

}
