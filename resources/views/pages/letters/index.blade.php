@include('components.layouts.header')
@include('components.layouts.sidebar')

<head>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        th, td {
            vertical-align: middle !important;
            text-align: center;
        }
        .action-btns {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 4px;
        }
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding: 5px 10px;
            margin-left: 5px;
        }
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #ced4da;
            border-radius: 4px;
            padding: 4px 8px;
        }
    </style>
</head>

<div class="content-body">
    <div class="container-fluid">
        <!-- Page Title -->
        <div class="row page-titles mx-0">
            <div class="col-sm-12 p-md-0">
                <div class="welcome-text text-center">
                    <h2 class="font-weight-bold text-primary">ပြည်ထဲရေးဝန်ကြီးဌာန၊ ဝန်ကြီးရုံး၊ ဝင်စာမှတ်ပုံတင်စာရင်းများ</h2>
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a class="btn btn-primary px-4 py-2 text-white shadow-sm" href="{{ route('letters.create') }}">
                <i class="fa fa-plus me-1"></i> ဝင်စာအသစ် မှတ်ပုံတင်ရန်
            </a>
        </div>

        <!-- Success Alert Message -->
        <div>
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>

        <!-- Letters Table Card -->
        <div class="row">
            <div class="col-xl-12 col-xxl-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h4 class="card-title font-weight-bold text-dark m-0">ဝင်စာများစာရင်းဇယား</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover text-center" id="lettersTable" width="100%">
                                <thead class="table-success align-middle text-center">
                                    <tr>
                                        <th class="bg-success text-white">စဉ်</th>
                                        <th class="bg-success text-white">မှတ်ပုံတင်အမှတ်</th>
                                        <th class="bg-success text-white">ရရှိသည့်ရက်စွဲ/အချိန်</th>
                                        <th class="bg-success text-white">စာမှတ်နှင့် ရက်စွဲ</th>
                                        <th class="bg-success text-white">အဆင့်အတန်း</th>
                                        <th class="bg-success text-white">အကြောင်းအရာ</th>
                                        <th class="bg-success text-white">ပေးပို့ဌာန</th>
                                        <th class="bg-success text-white">ပေးပို့သည့်နည်းလမ်း</th>
                                        <th class="bg-success text-white">ဆောင်ရွက်မည့်ဌာန</th>
                                        <th class="bg-success text-white">တွဲဖက်ဖိုင်</th>
                                        <th class="bg-success text-white">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($letters as $key => $row)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td><strong>{{ $row->registration_no }}</strong></td>
                                            <td>{{ $row->received_date }} <br><small class="text-muted">{{ $row->received_time }}</small></td>
                                            <td>{{ $row->letter_no }} <br><small class="text-muted">({{ $row->letter_date }})</small></td>
                                            <td>
                                                <span class="badge bg-info text-white mb-1">{{ $row->security_level }}</span><br>
                                                <span class="badge bg-warning text-dark">{{ $row->priority_level }}</span>
                                            </td>
                                            <td class="text-start">{{ $row->subject }}</td>
                                            <td>{{ $row->sender_department }} <br><small class="text-muted">({{ $row->sender_type }})</small></td>
                                            <td><span class="badge bg-secondary">{{ $row->sending_method ?? '-' }}</span></td>
                                            <td>
                                                @if ($row->department)
                                                    <strong>{{ $row->department->deptName }}</strong> <br>
                                                    <small class="text-muted">({{ $row->department->deptShortName }})</small>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if ($row->file_path)
                                                    <a href="{{ asset('public/storage/' . $row->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary shadow-sm">
                                                        <i class="fa fa-download"></i> ကြည့်ရန်
                                                    </a>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                <div class="action-btns">
                                                    <!-- Edit Button -->
                                                    <a href="{{ route('letters.edit', $row->id) }}" class="btn btn-warning btn-sm text-white shadow-sm" title="ပြင်ရန်">
                                                        <i class="fa fa-edit"></i>
                                                    </a>

                                                    <!-- Delete Button -->
                                                    <form onsubmit="return confirm('ဤဝင်စာမှတ်တမ်းကို ဖျက်ရန် သေချာပါသလား?');"
                                                          action="{{ route('letters.destroy', $row->id) }}" method="POST"
                                                          style="display: inline-block; margin: 0;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="ဖျက်ရန်">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <!-- DataTables ကိုယ်တိုင် empty state ကို ကိုင်တွယ်စေရန် ဤနေရာတွင် ဘာမှ မထည့်လည်းရပါသည် -->
                                    @endforelse  {{-- 👈 ဤနေရာတွင် @endforelse ဖြစ်ရပါမည် (endforeach မဟုတ်ပါ) --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DataTables Scripts (jQuery & DataTables JS) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Highlight CSS (Highlight အရောင်အတွက် သေသပ်စေရန်) -->
<style>
    .highlight {
        background-color: #ffeb3b; /* အဝါရောင် highlight */
        padding: 2px 4px;
        border-radius: 3px;
        font-weight: bold;
    }
</style>

<script>
    $(document).ready(function() {
        if ($('#lettersTable').length) {
            if ($.fn.DataTable.isDataTable('#lettersTable')) {
                $('#lettersTable').DataTable().destroy();
            }

            var table = $('#lettersTable').DataTable({
                "processing": true,
                "serverSide": false,
                "paging": true,
                "searching": true,
                "ordering": true,
                "pageLength": 10,
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "အားလုံး"]] ,
                "language": {
                    "search": "ရှာဖွေရန်:",
                    "lengthMenu": "တစ်မျက်နှာလျှင် _MENU_ ခုပြရန်",
                    "info": "ပြသနေသည် _START__ မှ _END__ ထိ (စုစုပေါင်း _TOTAL__ ခု)",
                    "infoEmpty": "အချက်အလက် မရှိပါ",
                    "zeroRecords": "ရှာဖွေတွေ့ရှိသော အချက်အလက် မရှိပါ",
                    "paginate": {
                        "first": "ပထမ",
                        "last": "နောက်ဆုံး",
                        "next": "ရှေ့သို့",
                        "previous": "နောက်သို့"
                    }
                },
                "order": [[0, 'asc']],
                
                // 👇 Search လုပ်လိုက်သော keyword ကို Highlight ပြပေးရန် drawCallback ထည့်ခြင်း
                "drawCallback": function(settings) {
                    var api = this.api();
                    var searchWord = api.search();

                    // အဟောင်းတွေကို ရှင်းထုတ်ခြင်း (remove old highlights)
                    $(api.table().body()).find('.highlight').each(function() {
                        var parent = this.parentNode;
                        parent.replaceChild(this.firstChild, this);
                        parent.normalize();
                    });

                    // စာလုံးရိုက်ထားမှသာ highlight လုပ်မည်
                    if (searchWord && searchWord.trim() !== '') {
                        var escWord = searchWord.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
                        var regExp = new RegExp('(' + escWord + ')', 'gi');

                        $(api.table().body()).find('td').each(function() {
                            // Action ကော်လံနှင့် ဖိုင် download ကော်လံတို့ကို ချန်လှပ်လိုပါက (ဥပမာ: index 9, 10 ကို မလုပ်လိုလျှင်)
                            // ဤနေရာတွင် text များကိုသာ ရှာဖွေ highlight လုပ်ပါမည်
                            var html = $(this).html();
                            // HTML tags များကို မထိဘဲ စာသားများကိုသာ ဓမ္မတာအတိုင်း highlight လုပ်ရန်
                            if (!$(this).find('a, button, form, span.badge').length) {
                                var newHtml = html.replace(regExp, '<span class="highlight">$1</span>');
                                $(this).html(newHtml);
                            }
                        });
                    }
                }
            });
        }
    });
</script>

@include('components.layouts.footer')