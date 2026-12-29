@include('components.layouts.header')
@include('components.layouts.sidebar')

<style>
    .letter-page-card {
        border: 1px solid #dbeafe;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(30, 64, 175, 0.06);
        overflow: hidden;
        background: #ffffff;
    }
    .filter-card {
        background: linear-gradient(135deg, #eff6ff 0%, #f5f3ff 55%, #ecfeff 100%);
        border: 1px solid #c7d2fe;
        border-radius: 14px;
    }
    .filter-card .form-control,
    .filter-card .form-select {
        background-color: #ffffff;
        border-color: #cbd5e1;
    }
    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: #0f766e;
        box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, 0.16);
    }
    .receiver-pill-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        border: 1px solid #99f6e4;
        background: linear-gradient(180deg, #ffffff 0%, #f0fdfa 100%);
        color: #0f766e;
        border-radius: 999px;
        padding: 4px 10px 4px 12px;
        font-size: 12.5px;
        line-height: 1.25;
        cursor: pointer;
        transition: all 0.16s ease;
        max-width: 100%;
    }
    .receiver-pill-btn:hover {
        border-color: #0f766e;
        background: #ccfbf1;
        transform: translateY(-1px);
    }
    .receiver-primary-text {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 185px;
        font-weight: 500;
    }
    .receiver-count-circle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 25px;
        height: 25px;
        padding: 0 6px;
        border-radius: 999px;
        background: #0f766e;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        box-shadow: 0 2px 6px rgba(15, 118, 110, 0.3);
    }
    .table-letters {
        border-collapse: separate;
        border-spacing: 0;
    }
    .table-letters thead th {
        background: #0f766e;
        color: #ffffff;
        font-weight: 600;
        font-size: 12.8px;
        white-space: nowrap;
        padding: 12px 12px;
        border: none;
    }
    .table-letters thead th:first-child {
        border-top-left-radius: 10px;
    }
    .table-letters thead th:last-child {
        border-top-right-radius: 10px;
    }
    .table-letters tbody tr.letter-row {
        transition: background-color 0.15s ease;
    }
    .table-letters tbody tr.letter-row:nth-child(odd) {
        background-color: #ffffff;
    }
    .table-letters tbody tr.letter-row:nth-child(even) {
        background-color: #f8fafc;
    }
    .table-letters tbody tr.letter-row:hover {
        background-color: #f0fdfa;
    }
    .table-letters tbody td {
        font-size: 13.5px;
        vertical-align: middle;
        border-bottom: 1px solid #e2e8f0;
        padding: 11px 12px;
    }
    .reg-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 8px;
        background: #f0fdfa;
        color: #0f766e;
        border: 1px solid #99f6e4;
        font-weight: 700;
    }
    .badge-soft-info {
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
        font-weight: 600;
    }
    .badge-soft-warning {
        background: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
        font-weight: 600;
    }
    .badge-soft-type {
        background: #f3e8ff;
        color: #6b21a8;
        border: 1px solid #e9d5ff;
        font-weight: 600;
    }
    .badge-soft-method {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 8px;
        background: #f0fdfa;
        color: #0f766e;
        border: 1px solid #99f6e4;
        font-weight: 600;
        font-size: 12px;
    }
    .subject-clamp {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        max-width: 260px;
    }
    mark.search-hl {
        background: linear-gradient(120deg, #fde047 0%, #facc15 100%);
        color: #0f172a;
        padding: 1px 3px;
        border-radius: 4px;
        font-weight: 700;
        box-shadow: 0 0 0 1px rgba(202, 138, 4, 0.25);
    }
    .modal-header-teal {
        background: #0f766e;
        color: #ffffff;
    }
    .modal-header-teal .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }
    .pagination .page-item.active .page-link {
        background-color: #0f766e;
        border-color: #0f766e;
        color: #ffffff;
    }
    .pagination .page-link {
        color: #0f766e;
    }
</style>

@php
    $filterDepts = $letters->pluck('department')->filter()->unique('id')->sortBy('deptName');
    $filterSecurity = $letters->pluck('security_level')->filter()->unique()->values();
    $filterMethods = $letters->pluck('sending_method')->filter()->unique()->values();
@endphp

<div class="content-body">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="mb-1 fw-bold text-dark">ထွက်စာစာရင်း</h2>
                <small class="text-muted">
                    စုစုပေါင်း <span id="visibleCount" class="fw-bold" style="color:#0f766e;">{{ $letters->count() }}</span> / {{ $letters->count() }} စောင်
                </small>
            </div>
            <a href="{{ route('outgoing-letters.create') }}" class="btn btn-primary px-3 py-2 rounded-3 shadow-sm">
                + ထွက်စာမှတ်ပုံတင်ရန်
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card letter-page-card">
            <div class="card-body">
                <!-- Search & Filter Bar -->
                <div class="filter-card p-3 mb-4">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold mb-1">ရှာဖွေရန် (Highlight)</label>
                            <input type="text" id="searchInput" class="form-control form-control-sm"
                                placeholder="မှတ်ပုံတင်၊ စာမှတ်၊ အကြောင်းအရာ၊ ဌာန...">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">ထုတ်ပေးသည့်ဌာန</label>
                            <select id="deptFilter" class="form-select form-select-sm">
                                <option value="">အားလုံး</option>
                                @foreach ($filterDepts as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->deptName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">လက်ခံသူအမျိုးအစား</label>
                            <select id="receiverTypeFilter" class="form-select form-select-sm">
                                <option value="">အားလုံး</option>
                                <option value="ဝန်ကြီးဌာန">ဝန်ကြီးဌာန</option>
                                <option value="ဌာနတွင်း">ဌာနတွင်း</option>
                                <option value="အခြား">အခြား</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">လုံခြုံမှုအဆင့်</label>
                            <select id="securityFilter" class="form-select form-select-sm">
                                <option value="">အားလုံး</option>
                                @foreach ($filterSecurity as $sec)
                                    <option value="{{ $sec }}">{{ $sec }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-semibold mb-1">ပေးပို့နည်းလမ်း</label>
                            <select id="methodFilter" class="form-select form-select-sm">
                                <option value="">အားလုံး</option>
                                @foreach ($filterMethods as $method)
                                    <option value="{{ $method }}">{{ $method }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1 d-grid">
                            <button type="button" id="resetFiltersBtn" class="btn btn-dark btn-sm">
                                Reset
                            </button>
                        </div>

                        <div class="col-md-2 mt-2">
                            <label class="form-label small fw-semibold mb-1">ပေးပို့ရက် (မှ)</label>
                            <input type="date" id="dateFrom" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2 mt-2">
                            <label class="form-label small fw-semibold mb-1">ပေးပို့ရက် (ထိ)</label>
                            <input type="date" id="dateTo" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-2 mt-2">
                            <label class="form-label small fw-semibold mb-1">တစ်မျက်နှာလျှင်</label>
                            <select id="perPageSelect" class="form-select form-select-sm">
                                <option value="10" selected>10 စောင်</option>
                                <option value="25">25 စောင်</option>
                                <option value="50">50 စောင်</option>
                                <option value="100">100 စောင်</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-letters align-middle mb-0" id="outgoingLettersTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>မှတ်ပုံတင်အမှတ်</th>
                                <th>စာမှတ် / ရက်စွဲ</th>
                                <th>ပေးပို့ရက် / အချိန်</th>
                                <th>ထုတ်ပေးသည့်ဌာန</th>
                                <th>လက်ခံမည့်သူ / ဌာန</th>
                                <th>အကြောင်းအရာ</th>
                                <th>လုံခြုံမှု / ဦးစားပေး</th>
                                <th>နည်းလမ်း</th>
                                <th>ဖိုင်</th>
                                <th class="text-center">လုပ်ဆောင်ချက်</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($letters as $index => $letter)
                                @php
                                    $rawReceivers = $letter->receiver_department;
                                    if (is_array($rawReceivers)) {
                                        $receivers = $rawReceivers;
                                    } elseif (is_string($rawReceivers) && $rawReceivers !== '') {
                                        $decoded = json_decode($rawReceivers, true);
                                        $receivers = is_array($decoded) ? $decoded : [$rawReceivers];
                                    } else {
                                        $receivers = [];
                                    }
                                    $receivers = array_values(array_filter(array_map('trim', $receivers)));
                                    $firstReceiver = $receivers[0] ?? '-';
                                    $extraCount = max(count($receivers) - 1, 0);

                                    $deptText = $letter->department
                                        ? $letter->department->deptName . ' (' . $letter->department->deptShortName . ')'
                                        : '-';

                                    $searchBlob = mb_strtolower(implode(' ', [
                                        $letter->registration_no,
                                        $letter->letter_no,
                                        $letter->subject,
                                        $letter->remarks,
                                        $deptText,
                                        $letter->receiver_type,
                                        implode(' ', $receivers),
                                        $letter->sending_method,
                                    ]));
                                @endphp
                                <tr class="letter-row"
                                    data-search="{{ $searchBlob }}"
                                    data-dept="{{ $letter->from_dept_id }}"
                                    data-receiver-type="{{ $letter->receiver_type }}"
                                    data-security="{{ $letter->security_level }}"
                                    data-method="{{ $letter->sending_method }}"
                                    data-date="{{ $letter->sent_date }}">
                                    <td class="text-muted fw-semibold row-index">{{ $index + 1 }}</td>
                                    <td class="text-nowrap">
                                        <span class="reg-badge hl-target">{{ $letter->registration_no }}</span>
                                    </td>
                                    <td class="text-nowrap">
                                        <div class="fw-semibold hl-target">{{ $letter->letter_no }}</div>
                                        <small class="text-muted">{{ $letter->letter_date }}</small>
                                    </td>
                                    <td class="text-nowrap">
                                        <div>{{ $letter->sent_date }}</div>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($letter->sent_time)->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        @if ($letter->department)
                                            <div class="fw-medium hl-target">{{ $letter->department->deptName }}</div>
                                            <small class="text-muted hl-target">({{ $letter->department->deptShortName }})</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-soft-type rounded-pill mb-1">{{ $letter->receiver_type }}</span>
                                        <div>
                                            @if (count($receivers) > 0)
                                                <button type="button"
                                                    class="receiver-pill-btn js-open-receivers"
                                                    data-reg="{{ $letter->registration_no }}"
                                                    data-type="{{ $letter->receiver_type }}"
                                                    data-receivers='@json($receivers)'>
                                                    <span class="receiver-primary-text hl-target">{{ $firstReceiver }}</span>
                                                    @if ($extraCount > 0)
                                                        <span class="receiver-count-circle">{{ $extraCount }}+</span>
                                                    @endif
                                                </button>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="subject-clamp hl-target" title="{{ $letter->subject }}">{{ $letter->subject }}</div>
                                        @if ($letter->remarks)
                                            <small class="text-muted d-block mt-1">မှတ်ချက် - <span class="hl-target">{{ $letter->remarks }}</span></small>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <div><span class="badge badge-soft-info rounded-pill">{{ $letter->security_level }}</span></div>
                                        <div class="mt-1"><span class="badge badge-soft-warning rounded-pill">{{ $letter->priority_level }}</span></div>
                                    </td>
                                    <td class="text-nowrap">
                                        <span class="badge-soft-method hl-target">{{ $letter->sending_method }}</span>
                                    </td>
                                    <td class="text-nowrap">
                                        @if ($letter->file_path)
                                            <a href="{{ url('public/storage/' . $letter->file_path) }}" target="_blank"
                                                class="btn btn-sm btn-outline-primary rounded-2">
                                                ကြည့်ရန်
                                            </a>
                                            @if ($letter->file_password)
                                                <div class="mt-1"><small class="text-danger">Password ပါ</small></div>
                                            @endif
                                        @else
                                            <span class="text-muted">မရှိ</span>
                                        @endif
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <a href="{{ route('outgoing-letters.edit', $letter->id) }}"
                                            class="btn btn-sm btn-warning rounded-2">ပြင်ရန်</a>

                                        <form action="{{ route('outgoing-letters.destroy', $letter->id) }}"
                                            method="POST" class="d-inline"
                                            onsubmit="return confirm('ဤထွက်စာမှတ်တမ်းကို ဖျက်မှာ သေချာပါသလား?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger rounded-2">ဖျက်ရန်</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr id="emptyDbRow">
                                    <td colspan="11" class="text-center py-4 text-muted">
                                        ထွက်စာမှတ်တမ်းများ မရှိသေးပါ။
                                    </td>
                                </tr>
                            @endforelse
                            <tr id="noFilterMatchRow" style="display: none;">
                                <td colspan="11" class="text-center py-4 text-muted">
                                    ရွေးချယ်ထားသော Filter နှင့် ကိုက်ညီသည့် ထွက်စာ မတွေ့ပါ။
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Bar -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3" id="paginationWrapper">
                    <small class="text-muted" id="paginationInfo"></small>
                    <nav aria-label="Outgoing letters pagination">
                        <ul class="pagination pagination-sm mb-0" id="paginationList"></ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Receivers Detail Modal -->
<div class="modal fade" id="receiversModal" tabindex="-1" aria-labelledby="receiversModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header modal-header-teal">
                <div>
                    <h5 class="modal-title fw-bold mb-0 text-white" id="receiversModalLabel">လက်ခံမည့်သူ / ဌာန စာရင်း</h5>
                    <small class="text-white-50" id="receiversModalMeta"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ol class="list-group list-group-numbered" id="receiversModalList"></ol>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">ပိတ်မည်</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function () {
        let currentPage = 1;

        function escapeRegex(str) {
            return str.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        function highlightElement($el, query) {
            if (!$el.data('origHtml')) {
                $el.data('origHtml', $el.html());
            }
            const origHtml = $el.data('origHtml');

            if (!query) {
                $el.html(origHtml);
                return;
            }

            const temp = document.createElement('div');
            temp.innerHTML = origHtml;

            const terms = query.split(/\s+/).filter(Boolean).map(escapeRegex);
            if (!terms.length) {
                $el.html(origHtml);
                return;
            }

            const regex = new RegExp('(' + terms.join('|') + ')', 'gi');

            function walk(node) {
                if (node.nodeType === Node.TEXT_NODE) {
                    const text = node.nodeValue;
                    if (!regex.test(text)) return;
                    regex.lastIndex = 0;

                    const frag = document.createDocumentFragment();
                    let lastIndex = 0;
                    let match;

                    while ((match = regex.exec(text)) !== null) {
                        if (match.index > lastIndex) {
                            frag.appendChild(document.createTextNode(text.slice(lastIndex, match.index)));
                        }
                        const mark = document.createElement('mark');
                        mark.className = 'search-hl';
                        mark.textContent = match[0];
                        frag.appendChild(mark);
                        lastIndex = match.index + match[0].length;
                    }
                    if (lastIndex < text.length) {
                        frag.appendChild(document.createTextNode(text.slice(lastIndex)));
                    }
                    node.parentNode.replaceChild(frag, node);
                } else if (node.nodeType === Node.ELEMENT_NODE && node.tagName !== 'MARK') {
                    Array.from(node.childNodes).forEach(walk);
                }
            }

            walk(temp);
            $el.html(temp.innerHTML);
        }

        function renderPagination(totalFiltered, perPage) {
            const $list = $('#paginationList').empty();
            const $info = $('#paginationInfo');

            if (totalFiltered === 0) {
                $info.text('ပြသရန် မှတ်တမ်း မရှိပါ။');
                $('#paginationWrapper').toggle($('.letter-row').length > 0);
                return;
            }

            const totalPages = Math.ceil(totalFiltered / perPage);
            if (currentPage > totalPages) currentPage = totalPages;

            const startIdx = (currentPage - 1) * perPage;
            const endIdx = Math.min(startIdx + perPage, totalFiltered);

            $info.text(`${startIdx + 1} - ${endIdx} / စုစုပေါင်း ${totalFiltered} စောင် (စာမျက်နှာ ${currentPage} / ${totalPages})`);
            $('#paginationWrapper').show();

            function addPageItem(label, page, disabled, active) {
                const $li = $('<li class="page-item"></li>')
                    .toggleClass('disabled', !!disabled)
                    .toggleClass('active', !!active);
                const $a = $('<a class="page-link" href="javascript:void(0)"></a>')
                    .text(label)
                    .data('page', page);
                $li.append($a).appendTo($list);
            }

            addPageItem('«', currentPage - 1, currentPage === 1, false);

            const windowSize = 2;
            const startPage = Math.max(1, currentPage - windowSize);
            const endPage = Math.min(totalPages, currentPage + windowSize);

            if (startPage > 1) {
                addPageItem('1', 1, false, currentPage === 1);
                if (startPage > 2) {
                    $list.append('<li class="page-item disabled"><span class="page-link">...</span></li>');
                }
            }

            for (let p = startPage; p <= endPage; p++) {
                addPageItem(String(p), p, false, p === currentPage);
            }

            if (endPage < totalPages) {
                if (endPage < totalPages - 1) {
                    $list.append('<li class="page-item disabled"><span class="page-link">...</span></li>');
                }
                addPageItem(String(totalPages), totalPages, false, currentPage === totalPages);
            }

            addPageItem('»', currentPage + 1, currentPage === totalPages, false);
        }

        function applyFilters(resetPage = false) {
            if (resetPage) currentPage = 1;

            const rawQ = ($('#searchInput').val() || '').trim();
            const q = rawQ.toLowerCase();
            const dept = $('#deptFilter').val();
            const rType = $('#receiverTypeFilter').val();
            const sec = $('#securityFilter').val();
            const method = $('#methodFilter').val();
            const dateFrom = $('#dateFrom').val();
            const dateTo = $('#dateTo').val();
            const perPage = parseInt($('#perPageSelect').val(), 10) || 10;

            const matchedRows = [];

            $('.letter-row').each(function () {
                const $row = $(this);
                const matchSearch = !q || String($row.data('search') || '').includes(q);
                const matchDept = !dept || String($row.data('dept')) === dept;
                const matchType = !rType || String($row.data('receiver-type')) === rType;
                const matchSec = !sec || String($row.data('security')) === sec;
                const matchMethod = !method || String($row.data('method')) === method;

                const rowDate = String($row.data('date') || '');
                const matchFrom = !dateFrom || (rowDate && rowDate >= dateFrom);
                const matchTo = !dateTo || (rowDate && rowDate <= dateTo);

                const show = matchSearch && matchDept && matchType && matchSec && matchMethod && matchFrom && matchTo;
                if (show) {
                    matchedRows.push($row);
                } else {
                    $row.hide();
                    $row.find('.hl-target').each(function () {
                        highlightElement($(this), '');
                    });
                }
            });

            const totalFiltered = matchedRows.length;
            const totalPages = Math.max(1, Math.ceil(totalFiltered / perPage));
            if (currentPage > totalPages) currentPage = totalPages;

            const startIdx = (currentPage - 1) * perPage;
            const endIdx = startIdx + perPage;

            matchedRows.forEach(function ($row, i) {
                const onPage = i >= startIdx && i < endIdx;
                $row.toggle(onPage);
                if (onPage) {
                    $row.find('.row-index').text(i + 1);
                    $row.find('.hl-target').each(function () {
                        highlightElement($(this), rawQ);
                    });
                }
            });

            $('#visibleCount').text(totalFiltered);
            $('#noFilterMatchRow').toggle(totalFiltered === 0 && $('.letter-row').length > 0);
            renderPagination(totalFiltered, perPage);
        }

        $('#searchInput, #deptFilter, #receiverTypeFilter, #securityFilter, #methodFilter, #dateFrom, #dateTo, #perPageSelect')
            .on('input change', function () {
                applyFilters(true);
            });

        $('#resetFiltersBtn').on('click', function () {
            $('#searchInput').val('');
            $('#deptFilter, #receiverTypeFilter, #securityFilter, #methodFilter, #dateFrom, #dateTo').val('');
            applyFilters(true);
        });

        $(document).on('click', '#paginationList .page-link', function () {
            const $li = $(this).closest('.page-item');
            if ($li.hasClass('disabled') || $li.hasClass('active')) return;
            currentPage = parseInt($(this).data('page'), 10) || 1;
            applyFilters(false);
        });

        $(document).on('click', '.js-open-receivers', function () {
            const reg = $(this).data('reg') || '';
            const type = $(this).data('type') || '';
            let list = $(this).data('receivers') || [];

            if (typeof list === 'string') {
                try { list = JSON.parse(list); } catch (e) { list = [list]; }
            }

            const rawQ = ($('#searchInput').val() || '').trim();
            const terms = rawQ ? rawQ.split(/\s+/).filter(Boolean).map(escapeRegex) : [];
            const regex = terms.length ? new RegExp('(' + terms.join('|') + ')', 'gi') : null;

            $('#receiversModalMeta').text(`မှတ်ပုံတင်အမှတ်: ${reg}  •  ${type} (${list.length} ခု)`);

            const $ol = $('#receiversModalList').empty();
            list.forEach(function (item) {
                const $li = $('<li class="list-group-item"></li>');
                if (regex) {
                    const str = String(item);
                    let last = 0;
                    let m;
                    regex.lastIndex = 0;
                    while ((m = regex.exec(str)) !== null) {
                        if (m.index > last) {
                            $li.append(document.createTextNode(str.slice(last, m.index)));
                        }
                        $('<mark class="search-hl"></mark>').text(m[0]).appendTo($li);
                        last = m.index + m[0].length;
                    }
                    if (last < str.length) {
                        $li.append(document.createTextNode(str.slice(last)));
                    }
                } else {
                    $li.text(item);
                }
                $li.appendTo($ol);
            });

            if (window.bootstrap && bootstrap.Modal) {
                const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('receiversModal'));
                modal.show();
            } else {
                $('#receiversModal').modal('show');
            }
        });

        applyFilters(true);
    });
</script>

@include('components.layouts.footer')