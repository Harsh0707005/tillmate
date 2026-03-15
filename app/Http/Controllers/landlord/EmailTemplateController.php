<?php

namespace App\Http\Controllers\landlord;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;

class EmailTemplateController extends Controller
{
    public function index()
    {
        $this->ensureDefaults();
        $templates = EmailTemplate::orderBy('name')->get();
        return view('landlord.email_templates.index', compact('templates'));
    }

    public function edit($id)
    {
        $template = EmailTemplate::findOrFail($id);
        return view('landlord.email_templates.edit', compact('template'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);
        $template = EmailTemplate::findOrFail($id);
        $template->update([
            'name' => $request->name,
            'subject' => $request->subject,
            'body' => $request->body,
            'is_active' => (bool) $request->get('is_active', true),
        ]);
        return redirect()->route('superadmin.email_templates.index')->with('message', 'Template updated successfully.');
    }

    protected function ensureDefaults(): void
    {
        $defaults = [
            [
                'key' => 'tenant_create',
                'name' => 'Tenant Registration',
                'subject' => 'Welcome to Tillmate',
                'body' => "Hi {{name}},\n\nYour Tillmate workspace is now live.\n\nYou're currently in a 7-day free trial with full access to POS, inventory, payments, and dashboard tools.\n\nNo charges will be made unless you activate a paid plan.\n\nNext steps:\n\n• Sign in: {{login_link}}\n\n• Complete setup: Add products, staff & payment settings\n\n• Explore: POS, QR payments, purchase orders\n\nNeed help? Our Help Center + in-app support are ready.\n\n— Tillmate Team",
            ],
            [
                'key' => 'trial_ending_reminder',
                'name' => 'Trial Ending Reminder — 24 Hours Left',
                'subject' => 'Trial ending soon — keep your Tillmate access',
                'body' => "Hi {{name}},\n\nYour Tillmate 7-day trial ends in 24 hours.\nTo avoid disruption, please update billing details here: {{billing_link}}.\nIf your plan isn’t activated, your dashboard access will pause until a subscription is confirmed.\n\n— Tillmate Team",
            ],
            [
                'key' => 'trial_ended_payment_needed',
                'name' => 'Trial Ended / Payment Needed',
                'subject' => 'Tillmate access paused — activate to continue',
                'body' => "Hi {{name}},\n\nYour free trial has ended. To continue using Tillmate, activate a subscription here: {{billing_link}}.\nAfter activation, your products, reports, and POS will be fully accessible again.\n\n— Tillmate Team",
            ],
            [
                'key' => 'subscription_activated',
                'name' => 'Subscription Activated',
                'subject' => 'Subscription confirmed — you’re set',
                'body' => "Hi {{name}},\n\nYour Tillmate subscription is active.\nYou now have uninterrupted access to POS, inventory, reporting & payments.\n\nInvoice: {{invoice_link}}\nManage billing: {{billing_link}}\n\n— Tillmate Team",
            ],
            [
                'key' => 'payment_failed',
                'name' => 'Payment Failed / Card Declined',
                'subject' => 'Payment issue — action required',
                'body' => "Hi {{name}},\n\nWe couldn’t process your most recent payment.\nPlease update your payment details here: {{billing_link}}.\nIf not resolved within 48 hours, account access may be paused.\n\n— Tillmate Team",
            ],
            [
                'key' => 'subscription_cancelled',
                'name' => 'Subscription Cancelled',
                'subject' => 'Subscription cancelled',
                'body' => "Hi {{name}},\n\nYour subscription has been cancelled.\nYou’ll retain access through: {{end_date}}.\nYou can reactivate anytime here: {{billing_link}}.\n\n— Tillmate Team",
            ],
            [
                'key' => 'account_deleted',
                'name' => 'Account Deleted',
                'subject' => 'Your Tillmate account has been deleted',
                'body' => "Hi {{name}},\n\nYour Tillmate account has now been permanently deleted.\nAll associated data has been removed and cannot be recovered.\nIf this was unexpected, reply immediately.\n\n— Tillmate Team",
            ],
        ];
        foreach ($defaults as $def) {
            EmailTemplate::firstOrCreate(
                ['key' => $def['key']],
                [
                    'name' => $def['name'],
                    'subject' => $def['subject'],
                    'body' => nl2br(e($def['body'])),
                    'is_active' => true,
                ]
            );
        }
    }
}


