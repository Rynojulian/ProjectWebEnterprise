<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function index()
    {
        $subs = Submission::with('comparisons','user')->latest()->paginate(20);
        return view('admin.submissions.index', compact('subs'));
    }

    public function show(Submission $submission)
    {
        $submission->load('comparisons','user');
        return view('admin.submissions.show', compact('submission'));
    }

    public function setStatus(Request $r, Submission $submission)
    {
        $r->validate(['status' => 'required|in:pending,processed,approved,rejected']);
        $submission->status = $r->status;
        $submission->save();
        return back()->with('status','Status updated.');
    }

    public function destroy(Submission $submission)
    {
        // delete file
        if ($submission->file_path && Storage::disk('public')->exists($submission->file_path)) {
            Storage::disk('public')->delete($submission->file_path);
        }
        $submission->delete();
        return back()->with('status','Submission deleted.');
    }
    
}
