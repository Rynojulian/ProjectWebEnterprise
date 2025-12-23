<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Submission;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalSubmissions = Submission::count();
        $pending = Submission::where('status', 'pending')->count();
        $highRisk = Submission::where('max_similarity', '>=', 70)->count();

        // Prepare weekly chart (last 7 days)
        $labels = [];
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $labels[] = $day->format('d M');
            $data[] = Submission::whereDate('created_at', $day)->count();
        }

        return view('admin.dashboard', compact('totalUsers','totalSubmissions','pending','highRisk','labels','data'));
    }

    public function settings()
    {
        // basic settings example (static for now)
        return view('admin.settings');
    }

    public function saveSettings(Request $r)
    {
        // Save settings to config / DB - example uses .env or DB based store (left as exercise)
        return back()->with('status','Settings saved (demo).');
    }
}
