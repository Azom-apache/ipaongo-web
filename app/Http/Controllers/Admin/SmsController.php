<?php

namespace App\Http\Controllers\Admin;

use App\BloodDoner;
use App\Http\Controllers\Controller;
use App\Services\SmsService;
use App\SmsLog;
use Illuminate\Http\Request;

class SmsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $logs = SmsLog::with('sender')->latest()->paginate(20);
        return view('admin.sms.index', compact('logs'));
    }

    public function send(Request $request, SmsService $sms)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'target' => 'required|in:selected,filtered',
            'ids' => 'required_if:target,selected|array',
            'ids.*' => 'integer',
        ], [
            'ids.required_if' => 'Please select at least one person.',
        ]);

        if (!$sms->isConfigured()) {
            return back()->withInput()->with('error', 'SMS gateway is not configured. Set SMS_API_KEY and SMS_SENDER_ID in the .env file.');
        }

        $query = $request->target === 'selected'
            ? BloodDoner::whereIn('id', $request->ids)
            : BloodDoner::query()->tap(fn ($q) => self::applyFilters($q, $request));

        $raw = $query->pluck('mobile');
        $numbers = $raw->map(fn ($m) => SmsService::normalize($m))->filter()->unique()->values()->all();
        $invalid = $raw->count() - count(array_filter($raw->map(fn ($m) => SmsService::normalize($m))->all()));

        if (!count($numbers)) {
            return back()->withInput()->with('error', 'No valid mobile numbers found for the chosen people.');
        }

        $result = $sms->send($numbers, $request->message);

        SmsLog::create([
            'message' => $request->message,
            'recipient_count' => count($numbers),
            'sent_count' => $result['sent'],
            'failed_count' => $result['failed'],
            'numbers' => implode(',', $numbers),
            'status' => $result['failed'] === 0 ? 'sent' : ($result['sent'] > 0 ? 'partial' : 'failed'),
            'response' => implode("\n", $result['responses']),
            'sent_by' => auth()->id(),
        ]);

        $note = $invalid > 0 ? " ({$invalid} skipped: invalid mobile number)" : '';

        if ($result['sent'] === 0) {
            return back()->withInput()->with('error', 'SMS sending failed. Gateway said: ' . \Illuminate\Support\Str::limit(implode(' | ', $result['responses']), 200));
        }

        return back()->with('success', "SMS sent to {$result['sent']} of " . count($numbers) . " numbers{$note}.");
    }

    /** Same filters as the Blood Donors / Volunteers list (BloodController@index). */
    public static function applyFilters($query, Request $request)
    {
        if ($request->filled('name')) {
            $term = '%' . trim($request->name) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)->orWhere('mobile', 'like', $term)->orWhere('email', 'like', $term);
            });
        }
        if ($request->filled('blood_group')) {
            $query->where('blood_group', $request->blood_group);
        }
        if ($request->filled('member_type')) {
            $query->where('member_type', $request->member_type);
        }
        if ($request->filled('district')) {
            $query->where('district', 'like', '%' . trim($request->district) . '%');
        }

        return $query;
    }
}
