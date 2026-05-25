<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ExpiryController extends Controller
{
    /**
     * Helper: get effective threshold (hybrid).
     * Uses settings override if present, else falls back to config default.
     */
    protected function getThresholdDays(): int
    {
        return (int) (Setting::where('key', 'expiry_threshold')->value('value')
            ?? config('inventory.expiry_threshold', 30));
    }

    /**
     * Display a listing of all drugs with expiry information.
     */
    public function index()
    {
        $drugs = Drug::orderBy('expiry_date')->get();
        return view('expiry.index', compact('drugs'));
    }

        /**
     * Show drugs that are nearing expiry (within threshold days).
     */
    public function nearing()
    {
        $thresholdDays = $this->getThresholdDays();
        $dateLimit     = Carbon::today()->addDays($thresholdDays);

        // Grab search query if provided
        $query = request('q');

        $drugs = Drug::query()
            ->where('is_active', true)
            ->whereDate('expiry_date', '>=', Carbon::today())
            ->whereDate('expiry_date', '<=', $dateLimit)
            ->when($query, function ($qBuilder) use ($query) {
                $qBuilder->where(function ($sub) use ($query) {
                    $sub->where('name', 'like', "%{$query}%")
                        ->orWhere('sku', 'like', "%{$query}%")
                        ->orWhere('batch_no', 'like', "%{$query}%");
                });
            })
            ->orderBy('expiry_date', 'asc')
            ->paginate(15);

        // Add days_to_expiry attribute
        $drugs->getCollection()->transform(function ($drug) {
            $drug->days_to_expiry = $drug->expiry_date
                ? Carbon::today()->diffInDays($drug->expiry_date, false)
                : null;
            return $drug;
        });

        return view('expiry.nearing', compact('drugs', 'thresholdDays', 'query'));
    }

    /**
     * Show expired drugs.
     */
    public function expired()
    {
        $drugs = Drug::expired()
                     ->orderBy('expiry_date', 'asc')
                     ->get();

        $drugs->each(function ($drug) {
            $drug->days_since_expiry = $drug->expiry_date
                ? Carbon::today()->diffInDays($drug->expiry_date)
                : null;

            if ($drug->is_expired && $drug->is_active) {
                $drug->is_active = false;
                $drug->save();
            }
        });

        return view('expiry.expired', compact('drugs'));
    }

    /**
     * Show unified expiry notifications (nearing + expired).
     */
    public function notifications(Request $request)
    {
        $q = trim($request->get('q', ''));

        $thresholdDays = $this->getThresholdDays();
        $today         = Carbon::today();
        $dateLimit     = $today->copy()->addDays($thresholdDays);

        $nearing = Drug::where('is_active', true)
            ->whereDate('expiry_date', '>=', $today)
            ->whereDate('expiry_date', '<=', $dateLimit)
            ->orderBy('expiry_date', 'asc')
            ->get()
            ->map(function ($drug) use ($today) {
                $drug->days_to_expiry = $drug->expiry_date
                    ? $today->diffInDays($drug->expiry_date, false)
                    : null;
                $drug->notification_type = 'nearing';
                return $drug;
            });

        $expired = Drug::expired()
            ->orderBy('expiry_date', 'asc')
            ->get()
            ->map(function ($drug) use ($today) {
                $drug->days_since_expiry = $drug->expiry_date
                    ? $today->diffInDays($drug->expiry_date)
                    : null;
                $drug->notification_type = 'expired';

                if ($drug->is_expired && $drug->is_active) {
                    $drug->is_active = false;
                    $drug->save();
                }

                return $drug;
            });

        $notifications = $nearing->merge($expired);

        if ($q !== '') {
            $notifications = $notifications->filter(function ($drug) use ($q) {
                return str_contains(strtolower($drug->name), strtolower($q))
                    || str_contains(strtolower($drug->sku ?? ''), strtolower($q))
                    || str_contains(strtolower($drug->batch_no ?? ''), strtolower($q));
            });
        }

        return view('expiry.notifications', compact('notifications', 'thresholdDays', 'q'));
    }

    /**
     * Show the form for setting expiry threshold.
     */
    public function threshold()
    {
        $current = $this->getThresholdDays();
        return view('expiry.threshold', compact('current'));
    }

    /**
     * Update expiry threshold (frontend override).
     */
    public function updateThreshold(Request $request)
    {
        $validated = $request->validate([
            'expiry_threshold' => 'required|integer|min:1|max:365',
        ]);

        Setting::updateOrCreate(
            ['key' => 'expiry_threshold'],
            ['value' => $validated['expiry_threshold']]
        );

        return redirect()->route('expiry.threshold')
                         ->with('success', 'Expiry threshold updated successfully.');
    }
}
