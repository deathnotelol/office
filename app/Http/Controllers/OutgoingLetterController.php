<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\OutgoingLetter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OutgoingLetterController extends Controller
{                    
    public function index()
    {
        $letters = OutgoingLetter::with('department')->latest()->get();
        return view('pages.outgoing_letters.index', compact('letters'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('pages.outgoing_letters.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'registration_no'          => 'required|string|unique:outgoing_letters,registration_no',
            'sent_date'                => 'required|date',
            'sent_time'                => 'required',
            'letter_no'                => 'required|string|max:255',
            'letter_date'              => 'required|date',
            'security_level'           => 'required|string|in:ရိုးရိုး,ကန့်သတ်,အတွင်းရေး,လျှို့ဝှက်,ထိပ်တန်းလျှို့ဝှက်',
            'priority_level'           => 'required|string|in:ရိုးရိုး,အရေးကြီး,အမြန်,ချက်ချင်း',
            'subject'                  => 'required|string',
            'remarks'                  => 'nullable|string',
            'letter_file'              => 'required|file|mimes:pdf,doc,docx,jpg,png|max:10240',
            'file_password'            => 'nullable|string|max:255',
            'from_dept_id'             => 'required|exists:departments,id',
            'receiver_type'            => 'required|string|in:ဝန်ကြီးဌာန,ဌာနတွင်း,အခြား',
            'receiver_ministry'        => 'nullable|array',
            'receiver_ministry.*'      => 'string',
            'receiver_internal_dept'   => 'nullable|array',
            'receiver_internal_dept.*' => 'string',
            'receiver_other'           => 'nullable|string',
            'sending_method'           => 'required|string|in:လက်ပေးချော,EDMS Mail ဖြင့်,EDMS Workflow ဖြင့်',
        ]);

        $receivers = $this->resolveReceivers($request);
        if (empty($receivers)) {
            return back()
                ->withInput()
                ->withErrors(['receiver_department' => 'လက်ခံမည့်သူ / ဌာန အနည်းဆုံးတစ်ခု ရွေးချယ်ပါ။']);
        }

        $filePath = null;
        if ($request->hasFile('letter_file')) {
            $file = $request->file('letter_file');
            $fileName = time() . '_' . $file->getClientOriginalName();

            $monthName = date('F');
            $dayNo = date('j');
            $folderPath = 'outgoing_letters/' . $monthName . '/' . $dayNo;

            $filePath = $file->storeAs($folderPath, $fileName, 'public');
        }

        OutgoingLetter::create([
            'registration_no'     => $validated['registration_no'],
            'sent_date'           => $validated['sent_date'],
            'sent_time'           => $validated['sent_time'],
            'letter_no'           => $validated['letter_no'],
            'letter_date'         => $validated['letter_date'],
            'security_level'      => $validated['security_level'],
            'priority_level'      => $validated['priority_level'],
            'subject'             => $validated['subject'],
            'remarks'             => $validated['remarks'] ?? null,
            'file_path'           => $filePath,
            'file_password'       => $validated['file_password'] ?? null,
            'from_dept_id'        => $validated['from_dept_id'],
            'receiver_type'       => $validated['receiver_type'],
            'receiver_department' => $receivers,
            'sending_method'      => $validated['sending_method'],
        ]);

        return redirect()
            ->route('outgoing-letters.index')
            ->with('success', 'ထွက်စာမှတ်ပုံတင်ခြင်း အောင်မြင်ပါသည်။');
    }

    public function edit($id)
    {
        $letter = OutgoingLetter::findOrFail($id);
        $departments = Department::all();
        return view('pages.outgoing_letters.edit', compact('letter', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $letter = OutgoingLetter::findOrFail($id);

        $validated = $request->validate([
            'registration_no'          => 'required|string|unique:outgoing_letters,registration_no,' . $id,
            'sent_date'                => 'required|date',
            'sent_time'                => 'required',
            'letter_no'                => 'required|string|max:255',
            'letter_date'              => 'required|date',
            'security_level'           => 'required|string|in:ရိုးရိုး,ကန့်သတ်,အတွင်းရေး,လျှို့ဝှက်,ထိပ်တန်းလျှို့ဝှက်',
            'priority_level'           => 'required|string|in:ရိုးရိုး,အရေးကြီး,အမြန်,ချက်ချင်း',
            'subject'                  => 'required|string',
            'remarks'                  => 'nullable|string',
            'letter_file'              => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:10240',
            'file_password'            => 'nullable|string|max:255',
            'from_dept_id'             => 'required|exists:departments,id',
            'receiver_type'            => 'required|string|in:ဝန်ကြီးဌာန,ဌာနတွင်း,အခြား',
            'receiver_ministry'        => 'nullable|array',
            'receiver_ministry.*'      => 'string',
            'receiver_internal_dept'   => 'nullable|array',
            'receiver_internal_dept.*' => 'string',
            'receiver_other'           => 'nullable|string',
            'sending_method'           => 'required|string|in:လက်ပေးချော,EDMS Mail ဖြင့်,EDMS Workflow ဖြင့်',
        ]);

        $receivers = $this->resolveReceivers($request);
        if (empty($receivers)) {
            return back()
                ->withInput()
                ->withErrors(['receiver_department' => 'လက်ခံမည့်သူ / ဌာန အနည်းဆုံးတစ်ခု ရွေးချယ်ပါ။']);
        }

        $filePath = $letter->file_path;
        if ($request->hasFile('letter_file')) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }

            $file = $request->file('letter_file');
            $fileName = time() . '_' . $file->getClientOriginalName();

            $monthName = date('F');
            $dayNo = date('j');
            $folderPath = 'outgoing_letters/' . $monthName . '/' . $dayNo;

            $filePath = $file->storeAs($folderPath, $fileName, 'public');
        }

        $letter->update([
            'registration_no'     => $validated['registration_no'],
            'sent_date'           => $validated['sent_date'],
            'sent_time'           => $validated['sent_time'],
            'letter_no'           => $validated['letter_no'],
            'letter_date'         => $validated['letter_date'],
            'security_level'      => $validated['security_level'],
            'priority_level'      => $validated['priority_level'],
            'subject'             => $validated['subject'],
            'remarks'             => $validated['remarks'] ?? null,
            'file_path'           => $filePath,
            'file_password'       => $validated['file_password'] ?? null,
            'from_dept_id'        => $validated['from_dept_id'],
            'receiver_type'       => $validated['receiver_type'],
            'receiver_department' => $receivers,
            'sending_method'      => $validated['sending_method'],
        ]);

        return redirect()
            ->route('outgoing-letters.index')
            ->with('success', 'ထွက်စာမှတ်တမ်း ပြင်ဆင်ပြီးပါပြီ။');
    }

    public function destroy($id)
    {
        $letter = OutgoingLetter::findOrFail($id);

        if ($letter->file_path && Storage::disk('public')->exists($letter->file_path)) {
            Storage::disk('public')->delete($letter->file_path);
        }

        $letter->delete();

        return redirect()
            ->route('outgoing-letters.index')
            ->with('success', 'ထွက်စာမှတ်တမ်း ဖျက်ပြီးပါပြီ။');
    }

    private function resolveReceivers(Request $request): array
    {
        if ($request->receiver_type === 'ဝန်ကြီးဌာန') {
            $items = $request->input('receiver_ministry', []);
        } elseif ($request->receiver_type === 'ဌာနတွင်း') {
            $items = $request->input('receiver_internal_dept', []);
        } else {
            $raw = (string) $request->input('receiver_other', '');
            $items = preg_split('/[\r\n,]+/', $raw) ?: [];
        }

        return collect((array) $items)
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}