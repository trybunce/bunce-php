<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Customers;

use trybunce\Bunce\SDK\BunceClient;
use trybunce\Bunce\SDK\BuncePaginatedResult;

/**
 * Access the Bunce customers API.
 *
 * @phpstan-type CustomerResponse array{customer_id?: ?string, first_name?: ?string, last_name?: ?string, email?: ?string, phone_no?: ?string, customer_created_at?: ?string, updated_at?: ?string, providers?: ?string, last_interaction?: ?string, devices?: list<DeviceResponse>|null, ...}
 * @phpstan-type DeviceResponse array{device_id?: ?string, device_type?: ?string, token?: ?string, created_at?: ?string, ...}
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
     * @param  array{customer_id?: ?string, email?: ?string, first_name: string, last_name: string, phone_no: string, devices?: list<array{device_type: string, device_token: string, ...}>|null, ...}  $customer
     * @return CustomerResponse
     */
    public function create(array $customer): array
    {
        $response = $this->client->post('/customers', $customer);
        /** @var CustomerResponse $data */
        $data = BunceClient::data($response);

        return $data;
    }

    /**
     * Each customer requires first_name, last_name, phone_no, and a customer_id or email.
     * Each returned customer includes customer_id, first_name, last_name, email and phone_no.
     *
     * @param  list<array{customer_id?: ?string, email?: ?string, first_name: string, last_name: string, phone_no: string, devices?: list<array{device_type: string, device_token: string, ...}>|null, ...}>  $customers
     * @return list<CustomerResponse>
     */
    public function bulkCreate(array $customers): array
    {
        $response = $this->client->post('/customers/bulk', ['customers' => $customers]);
        /** @var list<CustomerResponse> $data */
        $data = BunceClient::data($response);

        return $data;
    }

    /**
     * Returns customer fields such as customer_id, first_name, last_name, email and phone_no.
     *
     * @return CustomerResponse
     */
    public function get(string $customerId): array
    {
        $response = $this->client->get('/customers/' . BunceClient::pathSegment($customerId, 'customer ID'));
        /** @var CustomerResponse $data */
        $data = BunceClient::data($response);

        return $data;
    }

    /**
     * @param  array{email?: ?string, first_name?: string, last_name?: string, phone_no?: string, devices?: list<array{device_type: string, device_token: string, ...}>|null, ...}  $customer
     */
    public function update(string $customerId, array $customer): bool
    {
        $response = $this->client->put('/customers/' . BunceClient::pathSegment($customerId, 'customer ID'), $customer);

        return ($response['success'] ?? false) === true;
    }

    /**
     * Each returned customer includes customer_id, first_name, last_name, email and phone_no.
     *
     * @param  list<array{customer_id?: string, email?: ?string, first_name?: string, last_name?: string, phone_no?: string, devices?: list<array{device_type: string, device_token: string, ...}>|null, ...}>  $customers
     * @return list<CustomerResponse>
     */
    public function bulkUpdate(array $customers): array
    {
        $response = $this->client->put('/customers/bulk-update', ['customers' => $customers]);
        /** @var list<CustomerResponse> $data */
        $data = BunceClient::data($response);

        return $data;
    }

    /**
     * Each returned device includes device_id, device_type, token and created_at.
     *
     * @param  list<array{device_type: string, device_token: string, ...}>  $devices
     * @return list<DeviceResponse>
     */
    public function createDevices(string $customerId, array $devices): array
    {
        $response = $this->client->post('/customers/' . BunceClient::pathSegment($customerId, 'customer ID') . '/devices', ['devices' => $devices]);
        /** @var list<DeviceResponse> $data */
        $data = BunceClient::data($response);

        return $data;
    }

    /**
     * Each returned device includes device_id, device_type, token and created_at.
     *
     * @return list<DeviceResponse>
     */
    public function getDevices(string $customerId): array
    {
        $response = $this->client->get('/customers/' . BunceClient::pathSegment($customerId, 'customer ID') . '/devices');
        /** @var list<DeviceResponse> $data */
        $data = BunceClient::data($response);

        return $data;
    }

    /**
     * Returns a device with device_id, device_type, token and created_at.
     *
     * @param  array{current_device_token: string, device_type?: ?string, device_token?: ?string, ...}  $device
     * @return DeviceResponse
     */
    public function updateDevice(string $customerId, array $device): array
    {
        $response = $this->client->patch('/customers/' . BunceClient::pathSegment($customerId, 'customer ID') . '/devices', $device);
        /** @var DeviceResponse $data */
        $data = BunceClient::data($response);

        return $data;
    }

    /**
     * Each page item has the CustomerResponse shape.
     *
     * @param  array{per_page?: int, cursor?: string, customer_ids?: string|list<string>, emails?: string|list<string>}  $query
     */
    public function list(array $query = []): BuncePaginatedResult
    {
        if (isset($query['customer_ids']) && is_array($query['customer_ids'])) {
            $query['customer_ids'] = implode(',', $query['customer_ids']);
        }

        if (isset($query['emails']) && is_array($query['emails'])) {
            $query['emails'] = implode(',', $query['emails']);
        }

        return BuncePaginatedResult::fromResponse($this->client->get('/customers', $query));
    }
}
