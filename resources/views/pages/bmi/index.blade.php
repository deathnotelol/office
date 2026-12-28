@include('components.layouts.header')
@include('components.layouts.sidebar')

<head>
    <style>
        th,
        td {
            vertical-align: middle !important;
            text-align: center;
        }

        /* Action buttons များကို တစ်ကြောင်းတည်း ညီညာစွာ ပြရန် */
        .action-btns {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 4px;
            /* ခလုတ်များကြား အကွာအဝေး */
        }
    </style>
    <!-- DataTables Buttons CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
</head>

<div class="content-body">
    <div class="container-fluid">
        <!-- Page Title -->
        <div class="row page-titles mx-0">
            <div class="col-sm-12 p-md-0">
                <div class="welcome-text text-center">
                    <h2>ပြည်ထဲရေးဝန်ကြီးဌာန၊ ဝန်ကြီးရုံး၊ ဝန်ထမ်းများ၏ လစဉ် BMI စစ်ဆေးချက် မှတ်တမ်း</h2>
                </div>
            </div>
        </div>

        <!-- Excel ထုတ်ရန် Form (DataTables Buttons ကို လုံးဝ မသုံးတော့ပါ) -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a class="btn btn-primary p-3 text-white" href="{{ route('bmi.create') }}">
                ဝန်ထမ်း BMI အသစ်ထည့်သွင်းရန်
            </a>

            <!-- Excel Export Form -->
            <form action="{{ route('bmi.export') }}" method="GET" style="margin: 0;">
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="fa fa-file-excel-o"></i> Excel သို့ ထုတ်ယူရန် (Export)
                </button>
            </form>
        </div>

        <!-- Success Alert Message -->
        <div>
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>

        {{-- Filter Section (ဌာနအလိုက် Filter ထည့်ရန်) --}}
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="departmentFilter"><strong>ဌာနအလိုက် စစ်ထုတ်ရန် (Filter):</strong></label>
                    <select id="departmentFilter" class="form-control">
                        <option value="">အားလုံး (All Departments)</option>
                        @foreach ($bmis->unique('department') as $row)
                            <option value="{{ $row->department }}">{{ $row->department }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- BMI Table Card --}}
        <div class="row">
            <div class="col-xl-12 col-xxl-12">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title font-weight-bold">ဝန်ထမ်း BMI စာရင်းများ</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered text-center" id="bmiTable">
                                <thead class="align-middle text-center">
                                    <tr>
                                        <th class="align-middle bg-success text-white">စဉ်</th>
                                        <th class="align-middle bg-success text-white">ကိုယ်ပိုင်အမှတ်</th>
                                        <th class="align-middle bg-success text-white">အဆင့်</th>
                                        <th class="align-middle bg-success text-white">အမည်</th>
                                        <th class="align-middle bg-success text-white">ဌာန</th>
                                        <th class="align-middle bg-success text-white">အသက်</th>
                                        <th class="align-middle bg-success text-white">ကိုယ်အလေးချိန် (KG)</th>
                                        <th class="align-middle bg-success text-white">အရပ်အမြင့် (ပေ/လက်မ)</th>
                                        <th class="align-middle bg-success text-white">အရပ်အမြင့် (CM)</th>
                                        <th class="align-middle bg-success text-white">BMI တန်ဖိုး</th>
                                        <th class="align-middle bg-success text-white">ပို/လို အလေးချိန်</th>
                                        <th class="align-middle bg-success text-white">မှတ်ချက်</th>
                                        <th class="align-middle bg-success text-white">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($bmis as $key => $row)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $row->employee_id }}</td>
                                            <td>{{ $row->rank }} </td>
                                            <td>{{ $row->name }}</td>
                                            <td>{{ $row->department }}</td>
                                            <td>{{ $row->age }}</td>
                                            <td>{{ $row->weight }} KG</td>
                                            <td>{{ $row->height_feet }}' {{ $row->height_inches }}"</td>
                                            <td>{{ $row->height_cm }} CM</td>
                                            <td><strong>{{ $row->bmi }}</strong></td>
                                            <td>
                                                @if (isset($row->weight_diff))
                                                    @if ($row->weight_diff > 0)
                                                        <span class="text-danger fw-bold">+{{ $row->weight_diff }} KG
                                                            (ပိုနေ)
                                                        </span>
                                                    @elseif($row->weight_diff < 0)
                                                        <span class="text-warning fw-bold">{{ $row->weight_diff }} KG
                                                            (လိုနေ)</span>
                                                    @else
                                                        <span class="text-success fw-bold">ပုံမှန်အတိုင်း</span>
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ $row->remark }}</td>
                                            <td>
                                                <div class="action-btns">
                                                    <a class="btn btn-info btn-sm"
                                                        href="{{ route('bmi.show', $row->id) }}">View</a>
                                                    <a class="btn btn-primary btn-sm"
                                                        href="{{ route('bmi.edit', $row->id) }}">Edit</a>
                                                    <form
                                                        onsubmit="return confirm('ဤမှတ်တမ်းကို ဖျက်ရန် သေချာပါသလား?');"
                                                        action="{{ route('bmi.destroy', $row->id) }}" method="POST"
                                                        style="display: inline-block; margin: 0;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="btn btn-danger btn-sm">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="11" class="text-center">ရှာဖွေတွေ့ရှိသော ဝန်ထမ်း BMI
                                                အချက်အလက် မရှိပါ။</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ၁။ jQuery (မရှိမဖြစ် ပထမဆုံး) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- ၂။ DataTables မူလ JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- ၃။ DataTables Buttons နှင့် Excel ထုတ်ရန် မရှိမဖြစ် လိုအပ်သော script များ -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>



<!-- DataTables Initialization & Filter Script -->
<script>
    $(document).ready(function() {
        if ($('#bmiTable').length) {
            var table = $('#bmiTable').DataTable({
                "processing": true,
                "serverSide": false,
                "paging": true,
                "searching": true,
                "ordering": true,
                "pageLength": 10,
                "lengthMenu": [10, 25, 50, 100],
                "order": [[0, 'asc']]
                // ❌ 'buttons' ကို ဤနေရာတွင် လုံးဝ မသုံးတော့ပါ (Error မတက်စေရန်)
            });

            // ဌာနအလိုက် Dropdown Filter (Column 4)
            $('#departmentFilter').on('change', function() {
                var selectedDept = $(this).val();
                if (selectedDept === "") {
                    table.column(4).search('').draw(); 
                } else {
                    table.column(4).search('^' + selectedDept + '$', true, false).draw();
                }
            });

            console.log("BMI DataTable initialized successfully without buttons error.");
        }
    });
</script>

@include('components.layouts.footer')
