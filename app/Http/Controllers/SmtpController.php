<?php

namespace App\Http\Controllers;

use App\Models\SmtpSetting;
use Illuminate\Http\Request;

class SmtpController extends Controller
{
    public function index()
    {
        $smtp = SmtpSetting::firstOrCreate(
            ['id' => 1],
            [
                'mail_driver' => 'smtp',
                'mail_host' => '',
                'mail_port' => '587',
                'mail_username' => '',
                'mail_password' => '',
                'mail_encryption' => 'tls',
                'mail_from_address' => '',
                'mail_from_name' => '',
            ]
        );

        return view('admin.smtp.index', compact('smtp'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'mail_host' => 'required|string|max:255',
            'mail_port' => 'required|integer|between:1,65535',
            'mail_username' => 'required|string|max:255',
            'mail_password' => 'nullable|string|max:1024',
            'mail_encryption' => 'nullable|in:tls,ssl,',
            'mail_from_address' => 'required|email|max:255',
            'mail_from_name' => 'required|string|max:255',
        ]);

        $smtp = SmtpSetting::firstOrCreate(['id' => 1]);

        $data = [
            'mail_host' => $validated['mail_host'],
            'mail_port' => $validated['mail_port'],
            'mail_username' => $validated['mail_username'],
            'mail_encryption' => $validated['mail_encryption'] ?? '',
            'mail_from_address' => $validated['mail_from_address'],
            'mail_from_name' => $validated['mail_from_name'],
        ];

        // Password hanya diperbarui jika diisi; nilai lama tidak pernah dikirim balik ke browser.
        if ($request->filled('mail_password')) {
            $data['mail_password'] = $validated['mail_password'];
        }

        $smtp->update($data);

        return redirect()->back()->with('success', 'Pengaturan Email berhasil diperbarui.');
    }
}
