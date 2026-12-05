<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Messaging;

use trybunce\Bunce\SDK\BunceClient;

/**
 * Access the Bunce messaging API.
 */
class BunceMessaging
{
    public function __construct(protected readonly BunceClient $client)
    {
    }
    /**
     * @param array{subject: string, message: string, channel: string} $template
     * @return array<string, mixed>
     */
    public function createTemplate(array $template): array
    {
        /** @var array<string, mixed> $data */
        $data = $this->client->post('/messaging/transactional/templates', $template)['data'];
        return $data;
    }

    /**
     * @param array{per_page?: int, cursor?: string} $query
     */
    public function listTemplates(array $query = []): \trybunce\Bunce\SDK\BuncePaginatedResult
    {
        return \trybunce\Bunce\SDK\BuncePaginatedResult::fromResponse($this->client->get('/messaging/transactional/templates', $query));
    }

    /**
     * @param array{per_page?: int, cursor?: string} $query
     */
    public function list(array $query = []): \trybunce\Bunce\SDK\BuncePaginatedResult
    {
        return \trybunce\Bunce\SDK\BuncePaginatedResult::fromResponse($this->client->get('/messaging/transactional', $query));
    }

    /** @return array<string, mixed> */
    public function getTemplate(string $templateId): array
    {
        /** @var array<string, mixed> $data */
        $data = $this->client->get('/messaging/transactional/templates/' . BunceClient::pathSegment($templateId, 'template ID'))['data'];
        return $data;
    }

    /** @return array<string, mixed> */
    public function get(string $messageId): array
    {
        /** @var array<string, mixed> $data */
        $data = $this->client->get('/messaging/transactional/' . BunceClient::pathSegment($messageId, 'message ID'))['data'];
        return $data;
    }

    /** @param  array{sender_email?: string, sender_name?: string, email?: string, message_type?: string, subject?: string, text?: string, html?: string, customer_id?: string, template_id?: string, email_template_id?: string, variables?: array<string, mixed>, customer?: array<string, mixed>, ...}  $email */
    public function sendEmail(array $email): bool
    {
        return ($this->client->post('/messaging/transactional/send/email', $email)['success'] ?? false) === true;
    }

    /** @param  array{sender_id?: string, email?: string, customer_id?: string, subject?: string, message?: string, phone_no?: string, message_type?: string, template_id?: string, variables?: array<string, mixed>, customer?: array<string, mixed>, ...}  $sms */
    public function sendSms(array $sms): bool
    {
        return ($this->client->post('/messaging/transactional/send/sms', $sms)['success'] ?? false) === true;
    }

    /** @param  array{title?: string, email?: string, customer_id?: string, message?: string, provider?: string, message_type?: string, device_token?: string, device_type?: string, customer?: array<string, mixed>, ...}  $notification */
    public function sendPushNotification(array $notification): bool
    {
        return ($this->client->post('/messaging/transactional/send/push-notification', $notification)['success'] ?? false) === true;
    }

    /**
     * A phone number is required when the customer has no saved phone number.
     *
     * @param array{phone_no?: string, whatsapp_template_id: string, customer_id?: string, message?: string, message_type?: string, variables?: array<string, mixed>, customer?: array<string, mixed>, ...} $message
     */
    public function sendWhatsapp(array $message): bool
    {
        return ($this->client->post('/messaging/transactional/send/whatsapp', $message)['success'] ?? false) === true;
    }

}
