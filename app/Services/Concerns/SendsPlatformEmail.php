<?php

/*
 * Shared SMTP sending logic for platform email services.
 * Loads connection details from su_email_settings and sends
 * rendered Blade views as HTML email through Laravel's mailer.
 */

namespace App\Services\Concerns;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

trait SendsPlatformEmail
{
    // ---------------
    // Load SMTP credentials from su_email_settings
    // ---------------
    protected function emailSettings(): ?object
    {
        return DB::table('su_email_settings')->orderBy('id', 'desc')->first();
    }

    // ---------------
    // Super admins who receive staff alerts
    // ---------------
    protected function superAdmins()
    {
        return DB::table('su_users as u')
            ->join('su_user_roles as ur', 'ur.user_id', '=', 'u.id')
            ->join('su_roles as r', 'r.id', '=', 'ur.role_id')
            ->where('r.slug', 'super_admin')
            ->whereNull('u.deleted_at')
            ->get(['u.first_name', 'u.last_name', 'u.email'])
            ->filter(fn ($a) => ! empty($a->email))
            ->unique('email');
    }


    // ---------------
    // Resolve staff notification recipients for a workflow.
    // Includes the configured workflow sender address and all super admins.
    // ---------------
    protected function staffRecipients(object $settings, string $category): array
    {
        $sender = DB::table('su_settings')
            ->whereIn('setting_key', [
                'email_sender_' . $category . '_from_name',
                'email_sender_' . $category . '_from_address',
            ])
            ->pluck('setting_value', 'setting_key');

        $recipients = [];
        $configuredAddress = trim((string) ($sender['email_sender_' . $category . '_from_address'] ?? ''))
            ?: trim((string) ($settings->mail_from_address ?: ''));

        if ($configuredAddress !== '' && filter_var($configuredAddress, FILTER_VALIDATE_EMAIL)) {
            $recipients[strtolower($configuredAddress)] = [
                'email' => $configuredAddress,
                'name' => trim((string) ($sender['email_sender_' . $category . '_from_name'] ?? ''))
                    ?: ($settings->mail_from_name ?: 'Trinity Mabati'),
            ];
        }

        foreach ($this->superAdmins() as $admin) {
            $email = trim((string) ($admin->email ?? ''));
            if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            $key = strtolower($email);
            $recipients[$key] = [
                'email' => $email,
                'name' => trim(($admin->first_name ?? '') . ' ' . ($admin->last_name ?? '')) ?: 'Administrator',
            ];
        }

        return array_values($recipients);
    }

    // ---------------
    // Send one email via SMTP using the stored settings
    // ---------------
    protected function send(
        object $settings,
        string $toEmail,
        string $toName,
        string $subject,
        string $view,
        array  $data,
        string $category = 'general'
    ): void {
        $html = view($view, $data)->render();

        // Load category-specific sender identity; fall back to the global SMTP sender.
        $sender = DB::table('su_settings')
            ->whereIn('setting_key', [
                'email_sender_' . $category . '_from_name',
                'email_sender_' . $category . '_from_address',
                'email_sender_' . $category . '_reply_to',
            ])
            ->pluck('setting_value', 'setting_key');

        $fromAddress = trim((string) ($sender['email_sender_' . $category . '_from_address'] ?? ''))
            ?: ($settings->mail_from_address ?: $settings->mail_username);
        $fromName = trim((string) ($sender['email_sender_' . $category . '_from_name'] ?? ''))
            ?: ($settings->mail_from_name ?: null);
        $replyTo = trim((string) ($sender['email_sender_' . $category . '_reply_to'] ?? ''));

        config([
            'mail.mailers.platform' => [
                'transport'  => $settings->mail_driver ?: 'smtp',
                'host'       => $settings->mail_host,
                'port'       => $settings->mail_port,
                'encryption' => $settings->mail_encryption ?: null,
                'username'   => $settings->mail_username,
                'password'   => $settings->mail_password,
                'timeout'    => null,
            ],
        ]);

        try {
            Mail::mailer('platform')->html($html, function ($message) use ($toEmail, $toName, $subject, $fromAddress, $fromName, $replyTo) {
                $message->to($toEmail, $toName)
                    ->subject($subject)
                    ->from($fromAddress, $fromName);

                if ($replyTo !== '') {
                    $message->replyTo($replyTo);
                }
            });
        } catch (\Throwable $e) {
            Log::warning('Platform email send failed', [
                'to'    => $toEmail,
                'error' => $e->getMessage(),
            ]);
            throw new \RuntimeException('Unable to send email: ' . $e->getMessage());
        }
    }
}
