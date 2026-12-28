<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeBmi;

class EmployeeBmiController extends Controller
{
    public function index()
    {
        // paginate(10) အစား get() သို့မဟုတ် all() ဖြင့် ဒေတာအားလုံးကို ယူပါ
        // (DataTables က Frontend မှာ ကိုယ်တိုင် pagination လုပ်ပေးပါလိမ့်မယ်)
        $bmis = EmployeeBmi::latest()->get(); 
        
        return view('pages.bmi.index', compact('bmis'));
    }

    public function create()
    {
        return view('pages.bmi.create');
    }

    public function store(Request $request)
    {
        $this->saveBmiData($request);
        return redirect()->route('bmi.index')->with('success', 'ဝန်ထမ်း BMI မှတ်တမ်း အောင်မြင်စွာ သိမ်းဆည်းပြီးပါပြီ။');
    }

    public function show($id)
    {
        $bmi = EmployeeBmi::findOrFail($id);
        return view('pages.bmi.show', compact('bmi'));
    }

    public function edit($id)
    {
        $bmi = EmployeeBmi::findOrFail($id);
        return view('pages.bmi.edit', compact('bmi'));
    }

    public function update(Request $request, $id)
    {
        $bmi = EmployeeBmi::findOrFail($id);
        $this->saveBmiData($request, $bmi);
        return redirect()->route('bmi.index')->with('success', 'ဝန်ထမ်း BMI မှတ်တမ်း အောင်မြင်စွာ ပြင်ဆင်ပြီးပါပြီ။');
    }

    public function destroy($id)
    {
        $bmi = EmployeeBmi::findOrFail($id);
        $bmi->delete();
        return redirect()->route('bmi.index')->with('success', 'မှတ်တမ်း ဖျက်ပြီးပါပြီ။');
    }

    // BMI တွက်ချက်ခြင်းနှင့် သိမ်းဆည်းခြင်းအတွက် Helper function
    // BMI, CM နှင့် Weight Difference တွက်ချက်ခြင်းနှင့် သိမ်းဆည်းခြင်းအတွက် Helper function
    private function saveBmiData(Request $request, $bmi = null)
    {
        $request->validate([
            'employee_id' => 'required|string|max:50',
            'rank' => 'required|string|max:100',
            'name' => 'required|string|max:255',
            'department' => 'required|string|max:100',
            'age' => 'required|integer|min:15|max:100',
            'weight' => 'required|numeric|min:20|max:300',
            'height_feet' => 'required|integer|min:3|max:8',
            'height_inches' => 'nullable|integer|min:0|max:11',
        ]);

        $weight = $request->weight;
        $feet = $request->height_feet;
        $inches = $request->height_inches ?? 0;

        // စုစုပေါင်း လက်မနှင့် မီတာ တွက်ချက်ခြင်း
        $totalInches = ($feet * 12) + $inches;
        $meters = $totalInches * 0.0254;

        // စင်တီမီတာ (CM) တွက်ချက်ခြင်း
        $heightCm = $totalInches * 2.54;

        $bmiValue = 0;
        if ($meters > 0) {
            $bmiValue = $weight / ($meters * $meters);
        }

        // Ideal Weight (BMI 22 ကို အခြေခံ၍ ပို/လို တွက်ချက်သည်)
        $idealWeight = 22 * ($meters * $meters);
        $weightDiff = $weight - $idealWeight; // positive ဖြစ်ရင် ပိုနေ, negative ဖြစ်ရင် လိုနေ

        // BMI အပေါ်မူတည်၍ မှတ်ချက်သတ်မှတ်ခြင်း
        if ($bmiValue < 18.5) {
            $remark = "ကိုယ်အလေးချိန် နည်းပါး (Underweight) - " . abs(round($weightDiff, 1)) . " KG လိုနေပါသည်";
        } elseif ($bmiValue < 25) {
            $remark = "ပုံမှန် (Normal weight)";
        } elseif ($bmiValue < 30) {
            $remark = "ဝိတ်ပိုနေ (Overweight) - " . round($weightDiff, 1) . " KG ပိုနေပါသည်";
        } else {
            $remark = "ဝလွန် (Obese) - " . round($weightDiff, 1) . " KG ပိုနေပါသည်";
        }

        if ($request->filled('remark') && $bmi && $request->remark !== $bmi->remark) {
            $remark = $request->remark;
        }

        $data = [
            'employee_id' => $request->employee_id,
            'rank' => $request->rank,
            'name' => $request->name,
            'department' => $request->department,
            'age' => $request->age,
            'weight' => $weight,
            'height_feet' => $feet,
            'height_inches' => $inches,
            'height_cm' => round($heightCm, 2),         // CM တန်ဖိုး အသစ်တွက်ချက်သိမ်းဆည်းမည်
            'bmi' => round($bmiValue, 2),
            'weight_diff' => round($weightDiff, 2),     // ပို/လို အလေးချိန် အသစ်တွက်ချက်သိမ်းဆည်းမည်
            'remark' => $remark,
        ];

        if ($bmi) {
            $bmi->update($data);
        } else {
            EmployeeBmi::create($data);
        }
    }

    // Excel Export
    public function exportExcel()
    {
        $fileName = 'employee_bmi_list_' . date('Y-m-d') . '.csv';
        $bmis = EmployeeBmi::all();

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID', 'Employee ID', 'Rank', 'Name', 'Department', 'Age', 'Weight (KG)', 'Height (Feet/Inches)', 'Height (CM)', 'BMI', 'Weight Diff', 'Remark'];

        $callback = function() use($bmis, $columns) {
            $file = fopen('php://output', 'w');
            // UTF-8 BOM ထည့်ခြင်း (Excel တွင် မြန်မာစာ မှန်ကန်စွာပေါ်စေရန်)
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, $columns);

            foreach ($bmis as $index => $row) {
                fputcsv($file, [
                    $index + 1,
                    $row->employee_id,
                    $row->rank,
                    $row->name,
                    $row->department,
                    $row->age,
                    $row->weight,
                    $row->height_feet . "'" . $row->height_inches . '"',
                    $row->height_cm,
                    $row->bmi,
                    $row->weight_diff,
                    $row->remark
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
