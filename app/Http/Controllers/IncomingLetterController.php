<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\IncomingLetter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IncomingLetterController extends Controller
{
    public function index()
    {
        // department relationship ကို တွဲခေါ်ထားခြင်း
        $letters = IncomingLetter::with('department')->latest()->get();
        return view('pages.letters.index', compact('letters'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('pages.letters.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'registration_no'   => 'required|string|unique:incoming_letters,registration_no',
            'received_date'     => 'required|date',
            'received_time'     => 'required',
            'letter_no'         => 'required|string|max:255',
            'letter_date'       => 'required|date',
            'security_level'    => 'required|string',
            'priority_level'    => 'required|string',
            'subject'           => 'required|string',
            'letter_file'       => 'required|file|mimes:pdf,doc,docx,jpg,png|max:10240',
            'sender_type'       => 'required|string',
            'sender_date'       => 'required|date',
            'sending_method'    => 'required|string',
            'letter_action_dept'=> 'required',
        ]);

        $senderDepartment = '';
        if ($request->sender_type === 'ဝန်ကြီးဌာန') {
            $senderDepartment = $request->case_income_ministry;
        } elseif ($request->sender_type === 'ဌာနတွင်း') {
            $senderDepartment = $request->case_income_internal_dept;
        } else {
            $senderDepartment = $request->case_income_other;
        }

        $filePath = null;
        if ($request->hasFile('letter_file')) {
            $file = $request->file('letter_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            
            $monthName = date('F');
            $dayNo = date('j');
            $folderPath = 'incoming_letters/' . $monthName . '/' . $dayNo;

            $filePath = $file->storeAs($folderPath, $fileName, 'public');
        }

        IncomingLetter::create([
            'registration_no'   => $request->registration_no,
            'received_date'     => $request->received_date,
            'received_time'     => $request->received_time,
            'letter_no'         => $request->letter_no,
            'letter_date'       => $request->letter_date,
            'security_level'    => $request->security_level,
            'priority_level'    => $request->priority_level,
            'subject'           => $request->subject,
            'file_path'         => $filePath,
            'file_password'     => $request->file_password,
            'letter_action_dept' => $request->letter_action_dept,
            'sending_method' => $request->sending_method,
            'sender_type'       => $request->sender_type,
            'sender_department' => $senderDepartment,
            'sender_date'       => $request->sender_date,
        ]);

        return redirect()->route('letters.index')->with('success', 'ဝင်စာမှတ်ပုံတင်ခြင်း အောင်မြင်ပါသည်။');
    }

    // 👇 ဝင်စာပြင်ဆင်ရန် Form ဖော်ပြခြင်း
    public function edit($id)
    {
        $letter = IncomingLetter::findOrFail($id);
        $departments = Department::all();
        return view('pages.letters.edit', compact('letter', 'departments'));
    }

    // 👇 ပြင်ဆင်ထားသော အချက်အလက်များကို Update လုပ်ခြင်း
    public function update(Request $request, $id)
    {
        $letter = IncomingLetter::findOrFail($id);

        $request->validate([
            'registration_no'   => 'required|string|unique:incoming_letters,registration_no,' . $id,
            'received_date'     => 'required|date',
            'received_time'     => 'required',
            'letter_no'         => 'required|string|max:255',
            'letter_date'       => 'required|date',
            'security_level'    => 'required|string',
            'priority_level'    => 'required|string',
            'subject'           => 'required|string',
            'letter_file'       => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:10240',
            'sender_type'       => 'required|string',
            'sending_method'    => 'required|string',
            'sender_date'       => 'required|date',
            'letter_action_dept'=> 'required',
        ]);

        $senderDepartment = '';
        if ($request->sender_type === 'ဝန်ကြီးဌာန') {
            $senderDepartment = $request->case_income_ministry;
        } elseif ($request->sender_type === 'ဌာနတွင်း') {
            $senderDepartment = $request->case_income_internal_dept;
        } else {
            $senderDepartment = $request->case_income_other;
        }

        $filePath = $letter->file_path; // မူလ file path ကို အရင်ယူထားသည်
        if ($request->hasFile('letter_file')) {
            // ဖိုင်အသစ်တင်ပါက မူလဖိုင်ဟောင်းကို ဖျက်ပစ်မည်
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }

            $file = $request->file('letter_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            
            $monthName = date('F');
            $dayNo = date('j');
            $folderPath = 'incoming_letters/' . $monthName . '/' . $dayNo;

            $filePath = $file->storeAs($folderPath, $fileName, 'public');
        }

        $letter->update([
            'registration_no'   => $request->registration_no,
            'received_date'     => $request->received_date,
            'received_time'     => $request->received_time,
            'letter_no'         => $request->letter_no,
            'letter_date'       => $request->letter_date,
            'security_level'    => $request->security_level,
            'priority_level'    => $request->priority_level,
            'subject'           => $request->subject,
            'file_path'         => $filePath,
            'file_password'     => $request->file_password,
            'letter_action_dept' => $request->letter_action_dept,
            'sending_method'    => $request->sending_method,
            'sender_type'       => $request->sender_type,
            'sender_department' => $senderDepartment,
            'sender_date'       => $request->sender_date,
        ]);

        return redirect()->route('letters.index')->with('success', 'ဝင်စာမှတ်တမ်း ပြင်ဆင်ပြီးပါပြီ။');
    }

    public function destroy($id)
    {
        $letter = IncomingLetter::findOrFail($id);
        if ($letter->file_path && Storage::disk('public')->exists($letter->file_path)) {
            Storage::disk('public')->delete($letter->file_path);
        }
        $letter->delete();

        return redirect()->route('letters.index')->with('success', 'မှတ်တမ်း ဖျက်ပြီးပါပြီ။');
    }
}