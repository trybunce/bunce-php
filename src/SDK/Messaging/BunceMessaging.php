<?php

declare(strict_types=1);

namespace trybunce\Bunce\SDK\Messaging;

use trybunce\Bunce\SDK\BunceClient;

/**
 * Access the Bunce messaging API.
 *
 * @phpstan-type TemplateData array{id?: string, subject?: string, message?: string, channel?: string, created_at?: string|null, updated_at?: string|null, ...}
 * @phpstan-type MessageData array{id?: string, channel?: string, subject?: string|null, title?: string|null, message?: string|null, message_type?: string|null, created_at?: string|null, total_sent?: int, total_delivered?: int, total_failed?: int, total_complained?: int, total_bounced?: int, ...}
 */
class BunceMessaging
{
    public function __construct(protected readonly BunceClient $client)
    {
    }
    /**
     * @param array{subject: string, message: string, channel: string, ...} $template
     * @return TemplateData
     */
    public function createTemplate(array $template): array
    {
        /** @var TemplateData $data */
        $data = BunceClient::data($this->client->post('/messaging/transactional/templates', $template));
        return $data;
    }

    /**
     * Each page item has the TemplateData shape described on this class.
     *
     * @param array{per_page?: int, cursor?: string} $query
     */
    public function listTemplates(array $query = []): \trybunce\Bunce\SDK\BuncePaginatedResult
    {
        return \trybunce\Bunce\SDK\BuncePaginatedResult::fromResponse($this->client->get('/messaging/transactional/templates', $query));
    }

    /**
     * Each page item has the MessageData shape described on this class.
     *
     * @param array{per_page?: int, cursor?: string} $query
     */
    public function list(array $query = []): \trybunce\Bunce\SDK\BuncePaginatedResult
    {
        return \trybunce\Bunce\SDK\BuncePaginatedResult::fromResponse($this->client->get('/messaging/transactional', $query));
    }

    /** @return TemplateData */
    public function getTemplate(string $templateId): array
    {
        /** @var TemplateData $data */
        $data = BunceClient::data($this->client->get('/messaging/transactional/templates/' . BunceClient::pathSegment($templateId, 'template ID')));
        return $data;
    }

    /** @return MessageData */
    public function get(string $messageId): array
    {
        /** @var MessageData $data */
        $data = BunceClient::data($this->client->get('/messaging/transactional/' . BunceClient::pathSegment($messageId, 'message ID')));
        return $data;
    }

    /** @param  array{sender_email?: string, sender_name?: string, email?: string, message_type?: string, subject?: string, text?: string, html?: string, customer_id?: string, template_id?: string, email_template_id?: string, variables?: array<string, mixed>, customer?: array<string, mixed>, ...}  $email */
    public function sendEmail(array $email): bool
    {
        if (($email['variables'] ?? null) === []) {
            $email['variables'] = new \stdClass();
        }

        return ($this->client->post('/messaging/transactional/send/email', $email)['success'] ?? false) === true;
    }

    /** @param  array{sender_id?: string, email?: string, customer_id?: string, subject?: string, message?: string, phone_no?: string, message_type?: string, template_id?: string, variables?: array<string, mixed>, customer?: array<string, mixed>, ...}  $sms */
    public function sendSms(array $sms): bool
    {
        if (($sms['variables'] ?? null) === []) {
            $sms['variables'] = new \stdClass();
        }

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
        if (($message['variables'] ?? null) === []) {
            $message['variables'] = new \stdClass();
        }

        return ($this->client->post('/messaging/transactional/send/whatsapp', $message)['success'] ?? false) === true;
    }

}
