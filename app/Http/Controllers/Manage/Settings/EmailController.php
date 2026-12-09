<?php

namespace App\Http\Controllers\Manage\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Manage\Settings\UpdateEmailSettingsRequest;
use App\Models\Manage\System\EmailSetting;
use Illuminate\Support\Facades\DB;

class EmailController extends Controller
{
    // ---------------
    // Show Email Settings Form
    // ---------------
    public function index()
    {
        $emailSettings = EmailSetting::first();

        // Load sender identities for the supported public and admin workflows.
        $senderCategories = [
            'contact' => 'Contact',
            'order' => 'Orders',
            'payment' => 'Payments',
            'shipping' => 'Shipping',
            'quotation' => 'Quotations',
        ];

        $senderSettings = DB::table('su_settings')
            ->where('setting_key', 'like', 'email_sender_%')
            ->pluck('setting_value', 'setting_key')
            ->toArray();

        return view('manage.settings.email.index', compact('emailSettings', 'senderCategories', 'senderSettings'));
    }

    // ---------------
    // Save Email Settings
    // ---------------
    public function update(UpdateEmailSettingsRequest $request)
    {
        // Validate and save each workflow's sender identity separately from SMTP credentials.
        $request->validate([
            'sender' => 'nullable|array',
            'sender.*.from_name' => 'nullable|string|max:255',
            'sender.*.from_address' => 'nullable|email|max:255',
            'sender.*.reply_to' => 'nullable|email|max:255',
        ]);

        $data = [
            'mail_driver'       => $request->mail_driver,
            'mail_host'         => $request->smtp_host,
            'mail_port'         => $request->smtp_port,
            'mail_username'     => $request->smtp_user,
            'mail_encryption'   => $request->smtp_encrypt,
            'mail_from_address' => $request->mail_from,
            'mail_from_name'    => $request->mail_name,
        ];

        // ---------------
        // Only overwrite password when a new one is provided
        // ---------------
        if (filled($request->smtp_pass)) {
            $data['mail_password'] = $request->smtp_pass;
        }

        $existing = EmailSetting::first();
        if ($existing) {
            $existing->update($data);
        } else {
            EmailSetting::create($data);
        }

        foreach (['contact', 'order', 'payment', 'shipping', 'quotation'] as $category) {
            $values = $request->input('sender.' . $category, []);

            foreach (['from_name', 'from_address', 'reply_to'] as $field) {
                DB::table('su_settings')->updateOrInsert(
                    ['setting_key' => 'email_sender_' . $category . '_' . $field],
                    ['setting_value' => trim((string) ($values[$field] ?? ''))]
                );
            }
        }

        return redirect()->route('manage.settings.email.index')
            ->with('success', 'Email settings updated successfully.');
    }
}
