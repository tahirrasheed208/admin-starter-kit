<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Constant;
use App\Http\Controllers\Controller;
use App\Mail\TestEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:show-settings')->only(['index']);
        $this->middleware('can:update-settings')->except(['index']);
    }

    public function index()
    {
        $tab = request()->session()->get('tab', 'general');

        return view('admin.settings', [
            'title' => __('Settings'),
            'tab' => $tab,
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'target_email' => ['required'],
        ]);

        setting()->put('target_email', $request->target_email);

        return back()
            ->with('success', __('Settings updated successfully.'))
            ->with('tab', 'general');
    }

    public function updateSmtp(Request $request)
    {
        $request->validate([
            'mail_driver' => ['required'],
            'smtp_host' => [Rule::requiredIf($request->mail_driver === Constant::MAIL_DRIVER_SMTP)],
            'smtp_username' => [Rule::requiredIf($request->mail_driver === Constant::MAIL_DRIVER_SMTP)],
            'smtp_port' => [Rule::requiredIf($request->mail_driver === Constant::MAIL_DRIVER_SMTP)],
            'smtp_encryption' => [Rule::requiredIf($request->mail_driver === Constant::MAIL_DRIVER_SMTP)],
        ]);

        setting()->put('mail_driver', $request->mail_driver);

        if ($request->mail_driver === Constant::MAIL_DRIVER_SMTP) {
            setting()->put('smtp_host', $request->smtp_host);
            setting()->put('smtp_username', $request->smtp_username);
            setting()->put('smtp_port', $request->smtp_port);
            setting()->put('smtp_encryption', $request->smtp_encryption);
            setting()->put('smtp_from_email', $request->smtp_from_email);
        }

        if ($request->filled('smtp_password')) {
            setting()->put('smtp_password', encrypt($request->smtp_password));
        }

        return back()
            ->with('success', __('Settings updated successfully.'))
            ->with('tab', 'smtp');
    }

    public function sendTestEmail(Request $request)
    {
        try {
            Mail::to($request->send_to)->send(new TestEmail);

            return back()
                ->with('success', 'Test email was sent successfully! Please check your inbox to make sure it is delivered.')
                ->with('tab', 'smtp');
        } catch (\Throwable $th) {
            return back()
                ->with('error', $th->getMessage())
                ->with('tab', 'smtp');
        }
    }
}
