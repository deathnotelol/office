@include('components.layouts.header')
@include('components.layouts.sidebar')

<style>
    .case-page-header {
        background: linear-gradient(135deg, #3f37c9 0%, #5e35b1 100%);
        color: #fff;
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 18px;
        box-shadow: 0 6px 18px rgba(63, 55, 201, 0.16);
    }

    .case-page-header h2 {
        margin: 0;
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1.65;
        color: #fff;
    }

    .case-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .case-card .card-header {
        background: #fff;
        border-bottom: 1px solid #eef2f7;
        padding: 16px 20px;
    }

    .case-card .card-title {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
    }

    /* DataTable controls */
    .dataTables_wrapper .dataTables_top {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin: 0 !important;
        font-size: 0.9rem;
        color: #334155;
    }

    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 5px 10px;
        margin: 0 6px;
        background-color: #fff;
    }

    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 6px 12px;
        margin-left: 8px;
        min-width: 240px;
        outline: none;
        background-color: #fff;
    }

    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14);
    }

    /* Table & scroll */
    .case-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    #lettersTable {
        width: 100%;
        min-width: 1560px;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 0 !important;
        font-size: 0.88rem;
        line-height: 1.7;
    }

    #lettersTable thead th {
        background-color: #4338ca !important;
        color: #fff !important;
        font-weight: 600;
        vertical-align: middle !important;
        padding: 12px 14px !important;
        white-space: nowrap;
        border-bottom: 1px solid #3730a3 !important;
        border-right: 1px solid rgba(255, 255, 255, 0.18) !important;
        font-size: 0.84rem;
        position: sticky;
        top: 0;
        z-index: 2;
    }

    #lettersTable tbody td {
        vertical-align: middle !important;
        padding: 11px 12px !important;
        border-bottom: 1px solid #e2e8f0 !important;
        border-right: 1px solid #e2e8f0 !important;
        color: #1e293b;
        background-color: #fff;
        word-break: break-word;
    }

    #lettersTable tbody tr:nth-child(even) td {
        background-color: #f8fafc;
    }

    #lettersTable tbody tr:hover td {
        background-color: #eef2ff !important;
    }

    /* Sticky Action column (always visible on right) */
    #lettersTable th.sticky-action,
    #lettersTable td.sticky-action {
        position: sticky;
        right: 0;
        z-index: 3;
        box-shadow: -4px 0 10px rgba(15, 23, 42, 0.08);
    }

    #lettersTable thead th.sticky-action {
        z-index: 4;
        background-color: #3730a3 !important;
    }

    #lettersTable tbody td.sticky-action {
        background-color: #fff;
    }

    #lettersTable tbody tr:nth-child(even) td.sticky-action {
        background-color: #f8fafc;
    }

    #lettersTable tbody tr:hover td.sticky-action {
        background-color: #eef2ff !important;
    }

    /* Column widths */
    .col-no {
        width: 60px;
        text-align: center;
        white-space: nowrap;
    }

    .col-file {
        min-width: 180px;
        max-width: 230px;
        text-align: left;
    }

    .col-status {
        width: 110px;
        text-align: center;
        white-space: nowrap;
    }

    .col-date {
        width: 125px;
        text-align: center;
        white-space: nowrap;
    }

    .col-code {
        min-width: 160px;
        max-width: 200px;
        text-align: left;
    }

    .col-subject {
        min-width: 230px;
        max-width: 300px;
        text-align: left;
    }

    .col-remark {
        min-width: 260px;
        max-width: 340px;
        text-align: left;
    }

    .col-action {
        width: 185px;
        text-align: center;
        white-space: nowrap;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 600;
    }

    .action-btns {
        display: inline-flex;
        gap: 6px;
        align-items: center;
        justify-content: center;
    }

    .action-btns .btn {
        padding: 4px 10px;
        font-size: 0.78rem;
        border-radius: 6px;
        line-height: 1.3;
    }

    .dt-highlight {
        background-color: #fef08a;
        color: #0f172a;
        padding: 1px 3px;
        border-radius: 3px;
        font-weight: 600;
    }

    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        margin-top: 14px;
        font-size: 0.86rem;
        color: #475569;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #4338ca !important;
        color: #fff !important;
        border: 1px solid #4338ca !important;
        border-radius: 6px;
    }
</style>

<div class="content-body">
    <div class="container-fluid">
        <div class="case-page-header text-center">
            <h2>ပြည်ထဲရေးဝန်ကြီးဌာန၊ ဝန်ကြီးရုံး၊ e-Government ဌာန အမှုတွဲဖိုင်များ</h2>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <a class="btn btn-primary px-4 py-2 text-white rounded-3 shadow-sm" href="{{ route('caseList.create') }}">
                + အမှုတွဲများရေးသွင်းရန်
            </a>

            @if ($caseLists->total() > 0)
                <div class="text-muted small">
                    Showing <strong>{{ $caseLists->firstItem() }}</strong> to
                    <strong>{{ $caseLists->lastItem() }}</strong> of
                    <strong>{{ $caseLists->total() }}</strong> results.
                </div>
            @endif
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card case-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="card-title">အမှုတွဲများ</h2>
            </div>
            <div class="card-body">
                <div class="case-table-wrap">
                    <table class="table table-hover align-middle" id="lettersTable">
                        <thead>
                            <tr>
                                <th class="col-no">စဉ်</th>
                                <th class="col-file">ဖိုင်အမည်</th>
                                <th class="col-status">Status</th>
                                <th class="col-date">ရက်စွဲ</th>
                                <th class="col-code">စာအမှတ်</th>
                                <th class="col-subject">အကြောင်းအရာ</th>
                                <th class="col-remark">ဝင်စာတင်သည့်မှတ်ချက်</th>
                                <th class="col-date">ဝင်စာတင်သည့်ရက်</th>
                                <th class="col-date">ဝင်စာပြန်ကျသည့်ရက်</th>
                                <th class="col-date">အမှုတွဲပြီးပြတ်သည့်နေ့</th>
                                <th class="col-action sticky-action">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($caseLists as $key => $caseList)
                                <tr>
                                    <td class="col-no">
                                        {{ $caseLists->firstItem() ? $caseLists->firstItem() + $key : $key + 1 }}</td>
                                    <td class="col-file">{{ optional($caseList->caseFile)->fileName ?? 'N/A' }}</td>
                                    <td class="col-status">
                                        @php
                                            $statusClass = match ($caseList->status) {
                                                'Pending' => 'bg-warning text-dark',
                                                'Progress' => 'bg-info text-dark',
                                                'Completed' => 'bg-success text-white',
                                                default => 'bg-secondary text-white',
                                            };
                                        @endphp
                                        <span class="status-badge {{ $statusClass }}">{{ $caseList->status }}</span>
                                    </td>
                                    <td class="col-date">{{ $caseList->inLetterDate ?: '-' }}</td>
                                    <td class="col-code">{{ $caseList->inLetterNumber ?: '-' }}</td>
                                    <td class="col-subject">{{ $caseList->inLetterContent ?: '-' }}</td>
                                    <td class="col-remark" title="{{ $caseList->inLetterRemark }}">
                                        {{ \Illuminate\Support\Str::limit($caseList->inLetterRemark, 100, '...') }}
                                    </td>
                                    <td class="col-date">
                                        {{ formatDateToMyanmarNumbers($caseList->inLetterToDps ?: '-') }}</td>
                                    <td class="col-date">
                                        {{ formatDateToMyanmarNumbers($caseList->inLetterReturnDate ?: '-') }}</td>
                                    <td class="col-date">
                                        {{ formatDateToMyanmarNumbers($caseList->caseCompletedDate ?: '-') }}</td>
                                    <td class="col-action sticky-action">
                                        <div class="action-btns">
                                            <a class="btn btn-success"
                                                href="{{ route('caseList.show', $caseList->id) }}">View</a>
                                            <a class="btn btn-primary"
                                                href="{{ route('caseList.edit', $caseList->id) }}">Edit</a>
                                            <form
                                                onsubmit="return confirm('Are you sure you want to delete this case list?');"
                                                action="{{ route('caseList.destroy', $caseList->id) }}" method="POST"
                                                class="m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($caseLists instanceof \Illuminate\Pagination\LengthAwarePaginator && $caseLists->hasPages())
                    <div class="d-flex justify-content-center mt-3">
                        {{ $caseLists->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        const $table = $('#lettersTable');
        if (!$table.length) return;

        const thCount = $table.find('thead th').length;

        if ($.fn.DataTable.isDataTable($table)) {
            $table.DataTable().destroy();
        }

        const escapeRegex = (str) => str.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');

        function clearHighlights(container) {
            $(container).find('span.dt-highlight').each(function() {
                const parent = this.parentNode;
                $(this).replaceWith(this.childNodes);
                if (parent) parent.normalize();
            });
        }

        function highlightTextNodes(node, regex) {
            if (node.nodeType === Node.TEXT_NODE) {
                const text = node.nodeValue;
                if (!text || !regex.test(text)) return;
                regex.lastIndex = 0;

                const frag = document.createDocumentFragment();
                let lastIndex = 0;
                let match;

                while ((match = regex.exec(text)) !== null) {
                    if (match.index > lastIndex) {
                        frag.appendChild(document.createTextNode(text.slice(lastIndex, match.index)));
                    }
                    const span = document.createElement('span');
                    span.className = 'dt-highlight';
                    span.textContent = match[0];
                    frag.appendChild(span);
                    lastIndex = regex.lastIndex;
                }
                if (lastIndex < text.length) {
                    frag.appendChild(document.createTextNode(text.slice(lastIndex)));
                }
                node.parentNode.replaceChild(frag, node);
            } else if (
                node.nodeType === Node.ELEMENT_NODE &&
                !node.closest('a, button, form, .status-badge, .action-btns, script, style')
            ) {
                Array.from(node.childNodes).forEach((child) => highlightTextNodes(child, regex));
            }
        }

        $table.DataTable({
            processing: true,
            serverSide: false,
            scrollX: false,
            autoWidth: false,
            paging: true,
            searching: true,
            ordering: true,
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, 'အားလုံး']
            ],
            dom: '<"dataTables_top"lf>rt<"d-flex flex-wrap justify-content-between align-items-center mt-3"ip>',
            language: {
                search: 'ရှာဖွေရန်:',
                lengthMenu: 'တစ်မျက်နှာလျှင် _MENU_ ခုပြရန်',
                info: 'ပြသနေသည် _START_ မှ _END_ ထိ (စုစုပေါင်း _TOTAL_ ခု)',
                infoEmpty: 'အချက်အလက် မရှိပါ',
                zeroRecords: 'ရှာဖွေတွေ့ရှိသော အချက်အလက် မရှိပါ',
                paginate: {
                    first: 'ပထမ',
                    last: 'နောက်ဆုံး',
                    next: 'ရှေ့သို့',
                    previous: 'နောက်သို့'
                }
            },
            order: [
                [0, 'asc']
            ],
            columnDefs: [{
                orderable: false,
                targets: [thCount - 1]
            }],
            drawCallback: function() {
                const api = this.api();
                const body = api.table().body();
                clearHighlights(body);

                const searchWord = (api.search() || '').trim();
                if (!searchWord) return;

                const regex = new RegExp(escapeRegex(searchWord), 'gi');
                highlightTextNodes(body, regex);
            }
        });
    });
</script>

@include('components.layouts.footer')
