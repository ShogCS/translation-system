<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TranslationRequest;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use App\Mail\StatusChangeNotification;
use Illuminate\Support\Facades\Mail;

class RequestController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:pdf,docx|max:20480',
            'source_lang_id' => 'required|exists:document_lang,lang_id',
            'target_lang_id' => 'required|exists:document_lang,lang_id',
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();

        $encrypted = Crypt::encryptString(file_get_contents($file->getRealPath()));
        $path = 'translation_files/' . uniqid() . '.enc';
        Storage::disk('local')->put($path, $encrypted);

        $newRequest = TranslationRequest::create([
            'employee_id' => Auth::user()->employee_id,
            'EmployeeName' => Auth::user()->full_name,
            'EmployeeEmail' => Auth::user()->email,
            'Submited_by' => Auth::user()->employee_id,
            'status_id' => 1,
            'source_lang_id' => $validated['source_lang_id'],
            'target_lang_id' => $validated['target_lang_id'],
            'original_file_path' => $path,
            'original_file_name' => $file->getClientOriginalName(),
            'file_extension' => $extension,
            'file_size_mb' => round($file->getSize() / 1048576, 2),
            'created_at' => now(),
        ]);

        ActivityLog::create([
            'employee_id' => Auth::user()->employee_id,
            'request_id' => $newRequest->request_id,
            'action' => 'Submitted request #' . $newRequest->request_id . ' (' . $newRequest->original_file_name . ')',
            'created_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Request submitted successfully.');
    }

    public function requesterIndex()
    {
        $requests = TranslationRequest::with(['status', 'sourceLang', 'targetLang'])
            ->where('employee_id', Auth::user()->employee_id)
            ->orderByDesc('created_at')
            ->get();

        return view('requester', ['requests' => $requests]);
    }

    public function managerIndex()
    {
        $requests = TranslationRequest::with(['status', 'sourceLang', 'targetLang', 'submitter'])
            ->where('status_id', 1)
            ->orderByDesc('created_at')
            ->get();

        return view('manager', ['requests' => $requests]);
    }

    public function translatorIndex()
    {
        $requests = TranslationRequest::with(['status', 'sourceLang', 'targetLang', 'submitter'])
            ->where('status_id', 2)
            ->orderByDesc('created_at')
            ->get();

        return view('translator', ['requests' => $requests]);
    }

    public function approve(Request $request, $id)
    {
        $translationRequest = TranslationRequest::findOrFail($id);

        $translationRequest->update([
            'status_id' => 2,
            'Manager_id' => Auth::user()->employee_id,
            'Is_approved' => true,
            'Action_Date' => now(),
        ]);

        ActivityLog::create([
            'employee_id' => Auth::user()->employee_id,
            'request_id' => $translationRequest->request_id,
            'action' => 'Approved request #' . $translationRequest->request_id,
            'created_at' => now(),
        ]);

        Mail::to($translationRequest->EmployeeEmail)->send(
            new StatusChangeNotification($translationRequest, 'Your translation request has been approved.')
        );

        return redirect()->back()->with('success', "Request #{$translationRequest->request_id} approved.");
    }

    public function reject(Request $request, $id)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $translationRequest = TranslationRequest::findOrFail($id);

        $translationRequest->update([
            'status_id' => 3,
            'Manager_id' => Auth::user()->employee_id,
            'Is_approved' => false,
            'ManagerNote' => $validated['reason'],
            'Action_Date' => now(),
        ]);

        ActivityLog::create([
            'employee_id' => Auth::user()->employee_id,
            'request_id' => $translationRequest->request_id,
            'action' => 'Rejected request #' . $translationRequest->request_id . ' (' . $validated['reason'] . ')',
            'created_at' => now(),
        ]);

        Mail::to($translationRequest->EmployeeEmail)->send(
            new StatusChangeNotification($translationRequest, 'Your translation request has been rejected. Reason: ' . $validated['reason'])
        );

        return redirect()->back()->with('success', "Request #{$translationRequest->request_id} rejected.");
    }

    public function translate(Request $request, $id)
    {
        $translationRequest = TranslationRequest::findOrFail($id);

        if ($translationRequest->status_id != 2) {
            return redirect()->back()->with('error', 'This request is not approved yet and cannot be translated.');
        }

        $validated = $request->validate([
            'translated_file' => 'required|file|mimes:pdf,docx|max:20480',
        ]);

        $file = $request->file('translated_file');

        $encrypted = Crypt::encryptString(file_get_contents($file->getRealPath()));
        $path = 'translated_files/' . uniqid() . '.enc';
        Storage::disk('local')->put($path, $encrypted);

        $translationRequest->update([
            'translated_file_path' => $path,
            'translated_file_name' => $file->getClientOriginalName(),
            'Translated_by' => Auth::user()->employee_id,
            'status_id' => 4,
        ]);

        ActivityLog::create([
            'employee_id' => Auth::user()->employee_id,
            'request_id' => $translationRequest->request_id,
            'action' => 'Resolved request #' . $translationRequest->request_id,
            'created_at' => now(),
        ]);

        Mail::to($translationRequest->EmployeeEmail)->send(
            new StatusChangeNotification($translationRequest, 'Your request has been successfully resolved.')
        );

        return redirect()->back()->with('success', "Request #{$translationRequest->request_id} has been successfully resolved.");
    }

    public function download($id, $type)
    {
        $translationRequest = TranslationRequest::findOrFail($id);
        $user = Auth::user();

        $allowed = $user->role_id == 4
            || $translationRequest->employee_id == $user->employee_id
            || $user->role_id == 2
            || $user->role_id == 3;

        if (!$allowed) {
            abort(403, 'You do not have permission to access this file.');
        }

        if ($type === 'original') {
            $path = $translationRequest->original_file_path;
            $name = $translationRequest->original_file_name ?? 'original.' . $translationRequest->file_extension;
        } elseif ($type === 'translated') {
            $path = $translationRequest->translated_file_path;
            $name = $translationRequest->translated_file_name ?? 'translated.pdf';
        } else {
            abort(404);
        }

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'File not found.');
        }

        $encryptedContents = Storage::disk('local')->get($path);
        $decrypted = Crypt::decryptString($encryptedContents);

        return response($decrypted)
            ->header('Content-Type', 'application/octet-stream')
            ->header('Content-Disposition', 'inline; filename="' . $name . '"');
    }
}