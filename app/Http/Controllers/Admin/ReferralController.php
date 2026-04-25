<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// ══════════════════════════════════════════════════════════
// app/Http/Controllers/Admin/ReferralController.php
// ══════════════════════════════════════════════════════════
class ReferralController extends Controller
{
    public function index()
    {
        // TODO:
        // $settings = ReferralSetting::first() ?? (object)['referrer_points'=>100,'referred_points'=>50,'referral_limit'=>10];
        // $users    = User::with('referrals')->whereNotNull('referral_code')->paginate(20);
        $settings = (object)['referrer_points'=>100,'referred_points'=>50,'referral_limit'=>10];
        $users    = collect([]);
        return view('admin.dashboard.referral.index', compact('settings', 'users'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'referrer_points' => 'required|integer|min:0',
            'referred_points' => 'required|integer|min:0',
            'referral_limit'  => 'required|integer|min:1',
        ]);
        // TODO: ReferralSetting::updateOrCreate([], $request->only(['referrer_points','referred_points','referral_limit']));
        return redirect()->route('admin.referral.index')->with('success', 'Settings saved.');
    }
}