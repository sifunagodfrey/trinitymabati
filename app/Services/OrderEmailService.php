<?php

/*
 * Order lifecycle emails: new order confirmation, payment success
 * or failure, and order/payment/shipping status update notices.
 */

namespace App\Services;

use App\Models\Frontend\Order as FrontendOrder;
use App\Models\Manage\Ecommerce\Order as AdminOrder;
use App\Services\Concerns\SendsPlatformEmail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderEmailService
{
    use SendsPlatformEmail;

    // ---------------
    // Resolve county and location names for an order's shipping address.
    // Works with both Frontend\Order and Manage\Ecommerce\Order.
    // ---------------
    private function resolveShippingNames($order): array
    {
        $county = DB::table('su_counties')->find($order->shipping_county_id);
        $town   = $order->shipping_town_id
            ? DB::table('su_towns')->find($order->shipping_town_id)
            : null;

        return [
            'countyName'   => $county?->name ?? '-',
            'locationName' => $town?->name ?? '-',
        ];
    }

    // ---------------
    // Extract the optional site address and customer notes stored in the
    // existing order notes field, retaining compatibility with older orders.
    // ---------------
    private function resolveOrderAddressDetails($order): array
    {
        $siteAddress = '';
        $orderNotes = [];

        foreach (preg_split('/\r\n|\r|\n/', (string) ($order->notes ?? '')) as $line) {
            $line = trim($line);
            if (preg_match('/^(?:site|street) address\s*:\s*(.*)$/i', $line, $matches)) {
                $siteAddress = trim($matches[1]);
            } elseif (preg_match('/^order notes\s*:\s*(.*)$/i', $line, $matches)) {
                if (trim($matches[1]) !== '') $orderNotes[] = trim($matches[1]);
            } elseif ($line !== '') {
                $orderNotes[] = $line;
            }
        }

        return ['siteAddress' => $siteAddress, 'orderNotes' => implode("\n", $orderNotes)];
    }

    // ---------------
    // New order placed: confirmation email to the client.
    // Accepts both Frontend\Order and Manage\Ecommerce\Order.
    // ---------------
    public function sendNewOrderToClient($order): void
    {
        $settings = $this->emailSettings();

        if (! $settings?->mail_host) {
            Log::warning('OrderEmailService: no email settings found in su_email_settings.');
            return;
        }

        $order->loadMissing(['user', 'items']);

        $user = $order->user;
        if (! $user) return;

        $this->send(
            $settings,
            $user->email,
            trim($user->first_name . ' ' . $user->last_name),
            'Order Placed - ' . $order->order_code,
            'emails.client.new_order_placement',
            array_merge(
                ['order' => $order],
                $this->resolveShippingNames($order),
                $this->resolveOrderAddressDetails($order)
            ),
            'order'
        );
    }

    // ---------------
    // Cash on delivery: confirmation email to the client.
    // ---------------
    public function sendCodConfirmationToClient($order): void
    {
        $settings = $this->emailSettings();

        if (! $settings?->mail_host) {
            Log::warning('OrderEmailService: no email settings found in su_email_settings.');
            return;
        }

        $order->loadMissing(['user', 'items']);

        $user = $order->user;
        if (! $user) return;

        $this->send(
            $settings,
            $user->email,
            trim($user->first_name . ' ' . $user->last_name),
            'Order Confirmed (Pay on Delivery) - ' . $order->order_code,
            'emails.client.order_cod_confirmed',
            array_merge(['order' => $order], $this->resolveShippingNames($order), $this->resolveOrderAddressDetails($order)),
            'order'
        );
    }
    // ---------------
    // New order placed: alert every super admin.
    // Never throws, one failed recipient does not block the others.
    // ---------------
    public function sendNewOrderToStaff($order): void
    {
        try {
            $settings = $this->emailSettings();

            if (! $settings?->mail_host) {
                return;
            }

            $order->loadMissing(['user', 'items']);

            foreach ($this->staffRecipients($settings, 'order') as $admin) {
                try {
                    $this->send(
                        $settings,
                        $admin['email'],
                        $admin['name'],
                        'New Order - ' . $order->order_code,
                        'emails.system.new_order_admin',
                        array_merge(
                            ['order' => $order],
                            $this->resolveShippingNames($order),
                            $this->resolveOrderAddressDetails($order)
                        ),
                        'order'
                    );
                } catch (\Throwable $e) {
                    Log::warning('OrderEmailService: staff order alert failed', [
                        'to'    => $admin['email'],
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        } catch (\Throwable $e) {
            Log::warning('OrderEmailService: staff order alert failed', ['error' => $e->getMessage()]);
        }
    }
    // ---------------
    // Payment confirmed: success email to the client.
    // ---------------
    public function sendPaymentSuccessToClient($order): void
    {
        // ---------------
        // Admin Messages notification
        // ---------------
        app(AdminNotificationService::class)->paymentReceived($order);
        $settings = $this->emailSettings();

        if (! $settings?->mail_host) {
            Log::warning('OrderEmailService: no email settings found in su_email_settings.');
            return;
        }

        $order->loadMissing(['user', 'items']);
        $this->sendStaffEvent($settings, $order, 'payment', 'Payment Received - Order ' . $order->order_code,
            'Payment received for order ' . $order->order_code . '.');

        $user = $order->user;
        if (! $user) return;

        $this->send(
            $settings,
            $user->email,
            trim($user->first_name . ' ' . $user->last_name),
            'Payment Confirmed - Order ' . $order->order_code,
            'emails.client.order_payment_success',
            array_merge(
                ['order' => $order],
                $this->resolveShippingNames($order),
                $this->resolveOrderAddressDetails($order)
            ),
            'payment'
        );
    }

    // ---------------
    // Payment failed: notification email to the client.
    // ---------------
    public function sendPaymentFailedToClient($order, string $reason = ''): void
    {
        // ---------------
        // Admin Messages notification
        // ---------------
        app(AdminNotificationService::class)->paymentFailed($order, $reason);
        $settings = $this->emailSettings();

        if (! $settings?->mail_host) {
            Log::warning('OrderEmailService: no email settings found in su_email_settings.');
            return;
        }

        $order->loadMissing(['user', 'items']);
        $failureReason = $reason ?: 'The payment could not be completed.';
        $this->sendStaffEvent($settings, $order, 'payment', 'Payment Failed - Order ' . $order->order_code,
            'Payment failed for order ' . $order->order_code . '.', $failureReason);

        $user = $order->user;
        if (! $user) return;

        $this->send(
            $settings,
            $user->email,
            trim($user->first_name . ' ' . $user->last_name),
            'Payment Failed - Order ' . $order->order_code,
            'emails.client.order_payment_failed',
            array_merge(
                [
                    'order'  => $order,
                    'reason' => $reason ?: 'The payment( could not be completed.',
                ],
                $this->resolveShippingNames($order),
                $this->resolveOrderAddressDetails($order)
            ),
            'payment'
        );
    }

    // ---------------
    // Order update notification: sent to the customer.
    // Triggered when admin or seller changes order, payment, or shipping status.
    // Accepts both Frontend\Order and Manage\Ecommerce\Order.
    // ---------------
    public function sendOrderUpdateEmails($order, array $oldStatuses, array $newStatuses, string $updatedBy = 'admin'): void
    {
        $settings = $this->emailSettings();
        if (! $settings?->mail_host) {
            Log::warning('OrderEmailService: no email settings, cannot send order update emails.');
            return;
        }

        // Compute only the fields that actually changed
        $changes = [];
        $fieldLabels = [
            'status'          => 'Order Status',
            'payment_status'  => 'Payment Status',
            'shipping_status' => 'Shipping Status',
        ];

        foreach ($fieldLabels as $field => $label) {
            $old = $oldStatuses[$field] ?? null;
            $new = $newStatuses[$field] ?? null;
            if ($old !== $new) {
                $changes[$label] = [
                    'old' => ucwords(str_replace('_', ' ', $old ?? '-')),
                    'new' => ucwords(str_replace('_', ' ', $new ?? '-')),
                ];
            }
        }

        if (empty($changes)) {
            return; // nothing changed
        }

        $order->loadMissing(['user', 'items']);

        // Send an internal email as well as retaining the existing dashboard notification.
        $emailCategory = isset($changes['Shipping Status']) ? 'shipping'
            : (isset($changes['Payment Status']) ? 'payment' : 'order');
        $changeLines = [];
        foreach ($changes as $label => $change) {
            $changeLines[] = $label . ': ' . $change['old'] . ' -> ' . $change['new'];
        }
        $this->sendStaffEvent(
            $settings,
            $order,
            $emailCategory,
            'Order Updated - ' . $order->order_code,
            implode("\n", $changeLines)
        );

        // -------------------
        // 1. Email to customer
        // -------------------
        $customer = $order->user;
        if ($customer) {
            try {
                // Use the most specific sender identity for the changed status.
                $emailCategory = isset($changes['Shipping Status']) ? 'shipping'
                    : (isset($changes['Payment Status']) ? 'payment' : 'order');

                $this->send(
                    $settings,
                    $customer->email,
                    trim($customer->first_name . ' ' . $customer->last_name),
                    'Order Updated - ' . $order->order_code,
                    'emails.client.order_updated',
                    array_merge(
                        ['order' => $order, 'changes' => $changes, 'updatedBy' => $updatedBy],
                        $this->resolveShippingNames($order),
                        $this->resolveOrderAddressDetails($order)
                    ),
                    $emailCategory
                );
            } catch (\Throwable $e) {
                Log::warning('Failed to send order update email to customer', [
                    'order_id' => $order->id,
                    'email'    => $customer->email,
                    'error'    => $e->getMessage(),
                ]);
            }
        }

    }

    // ---------------
    // Send an internal order, payment or shipping alert to configured sender
    // address and super admins without interrupting the customer workflow.
    // ---------------
    private function sendStaffEvent(
        object $settings,
        $order,
        string $category,
        string $subject,
        string $summary,
        string $reason = ''
    ): void {
        foreach ($this->staffRecipients($settings, $category) as $recipient) {
            try {
                $this->send(
                    $settings,
                    $recipient['email'],
                    $recipient['name'],
                    $subject,
                    'emails.system.order_event_admin',
                    [
                        'order' => $order,
                        'headline' => $subject,
                        'summary' => $summary,
                        'reason' => $reason,
                    ],
                    $category
                );
            } catch (\Throwable $e) {
                Log::warning('OrderEmailService: staff event alert failed', [
                    'to' => $recipient['email'],
                    'order_id' => $order->id,
                    'category' => $category,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

}
