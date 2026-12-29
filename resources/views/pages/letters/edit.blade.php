@include('components.layouts.header')
@include('components.layouts.sidebar')

<div class="content-body">
    <div class="container-fluid">
        <!-- Page Title -->
        <div class="row page-titles mx-0">
            <div class="col-sm-12 p-md-0">
                <div class="welcome-text">
                    <h2>ဝင်စာမှတ်ပုံတင် ပြင်ဆင်ခြင်း (Edit)</h2>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('letters.update', $letter->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <!-- ဘယ်ဘက်ခြမ်း -->
                <div class="col-xl-7 col-xxl-7">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-danger">* are required fields.</p>

                            <div class="form-group mb-3">
                                <label>မှတ်ပုံတင်အမှတ် <span class="text-danger">*</span></label>
                                <input type="text" name="registration_no" class="form-control" required
                                    value="{{ old('registration_no', $letter->registration_no) }}">
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group mb-3">
                                    <label>ရရှိသည့်ရက်စွဲ <span class="text-danger">*</span></label>
                                    <input type="date" name="received_date" class="form-control" required
                                        value="{{ old('received_date', $letter->received_date) }}">
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label>အချိန်</label>
                                    <input type="time" name="received_time" class="form-control" required
                                        value="{{ old('received_time', $letter->received_time) }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group mb-3">
                                    <label>စာမှတ် <span class="text-danger">*</span></label>
                                    <input type="text" name="letter_no" class="form-control" required
                                        value="{{ old('letter_no', $letter->letter_no) }}">
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label>ရက်စွဲ <span class="text-danger">*</span></label>
                                    <input type="date" name="letter_date" class="form-control" required
                                        value="{{ old('letter_date', $letter->letter_date) }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group mb-3">
                                    <label>လိုခြုံမှုအဆင့်အတန်း <span class="text-danger">*</span></label>
                                    <select name="security_level" class="form-control" required>
                                        <option value="ရိုးရိုး"
                                            {{ $letter->security_level == 'ရိုးရိုး' ? 'selected' : '' }}>ရိုးရိုး
                                        </option>
                                        <option value="ကန့်သတ်"
                                            {{ $letter->security_level == 'ကန့်သတ်' ? 'selected' : '' }}>ကန့်သတ်
                                        </option>
                                        <option value="အတွင်းရေး"
                                            {{ $letter->security_level == 'အတွင်းရေး' ? 'selected' : '' }}>
                                            အတွင်းရေး</option>
                                        <option value="လျှို့ဝှက်"
                                            {{ $letter->security_level == 'လျှို့ဝှက်' ? 'selected' : '' }}>
                                            လျှို့ဝှက်</option>
                                        <option value="ထိပ်တန်းလျှို့ဝှက်"
                                            {{ $letter->security_level == 'ထိပ်တန်းလျှို့ဝှက်' ? 'selected' : '' }}>
                                            ထိပ်တန်းလျှို့ဝှက်</option>
                                    </select>
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label>ဦးစားပေးအဆင့်အတန်း <span class="text-danger">*</span></label>
                                    <select name="priority_level" class="form-control" required>
                                        <option value="ရိုးရိုး"
                                            {{ $letter->priority_level == 'ရိုးရိုး' ? 'selected' : '' }}>ရိုးရိုး
                                        </option>
                                        <option value="အရေးကြီး"
                                            {{ $letter->priority_level == 'အရေးကြီး' ? 'selected' : '' }}>အရေးကြီး
                                        </option>
                                        <option value="အမြန်"
                                            {{ $letter->priority_level == 'အမြန်' ? 'selected' : '' }}>အမြန်
                                        </option>
                                        <option value="အရေးကြီး"
                                            {{ $letter->priority_level == 'အရေးကြီး' ? 'selected' : '' }}>အရေးကြီး
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label>အကြောင်းအရာ <span class="text-danger">*</span></label>
                                <textarea name="subject" class="form-control" rows="4" required>{{ old('subject', $letter->subject) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ညာဘက်ခြမ်း -->
                <div class="col-xl-5 col-xxl-5">
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label>File (အသစ်လဲလိုမှသာ ရွေးပါ)</label>
                                <input type="file" name="letter_file" class="form-control">
                                @if ($letter->file_path)
                                    <small class="text-success">လက်ရှိဖိုင်: <a
                                            href="{{ asset('public/storage/' . $letter->file_path) }}"
                                            target="_blank">ကြည့်ရန်</a></small>
                                @endif
                            </div>

                            <div class="form-group mb-3">
                                <label>Password (Optional)</label>
                                <input type="password" name="file_password" class="form-control"
                                    value="{{ $letter->file_password }}" placeholder="Password">
                            </div>

                            <!-- ပေးပို့သူ Tabs -->
                            <div class="form-group mb-3">
                                <label>ပေးပို့သူ <span class="text-danger">*</span></label>
                                <ul class="nav nav-pills mb-3" id="senderTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button
                                            class="nav-link {{ $letter->sender_type == 'ဝန်ကြီးဌာန' ? 'active' : '' }}"
                                            id="ministry-tab" data-bs-toggle="pill" data-bs-target="#ministry-content"
                                            type="button" role="tab">ဝန်ကြီးဌာန</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button
                                            class="nav-link {{ $letter->sender_type == 'ဌာနတွင်း' ? 'active' : '' }}"
                                            id="internal-tab" data-bs-toggle="pill"
                                            data-bs-target="#internal-content" type="button"
                                            role="tab">ဌာနတွင်း</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link {{ $letter->sender_type == 'အခြား' ? 'active' : '' }}"
                                            id="other-tab" data-bs-toggle="pill" data-bs-target="#other-content"
                                            type="button" role="tab">အခြား</button>
                                    </li>
                                </ul>

                                <input type="hidden" name="sender_type" id="sender_type"
                                    value="{{ $letter->sender_type }}">

                                <div class="tab-content" id="senderTabContent">
                                    <!-- ဝန်ကြီးဌာန Content -->
                                    <div class="tab-pane fade {{ $letter->sender_type == 'ဝန်ကြီးဌာန' ? 'show active' : '' }}"
                                        id="ministry-content" role="tabpanel">
                                        <div class="form-group">
                                            <label>ဝန်ကြီးဌာန</label>
                                            <select id="case_income_ministry" name="case_income_ministry"
                                                class="form-control">
                                                <option value=""></option>
                                                @foreach ([
        'နိုင်ငံတော်သမ္မတရုံး',
        'ပြည်ထောင်စုအစိုးရအဖွဲ့ရုံး',
        'ပြည်ထောင်စုလွှတ်တော်ရုံး',
        'ပြည်သူ့လွှတ်တော်ရုံး',
        'အမျိုးသားလွှတ်တော်ရုံး',
        'ပြည်ထောင်စုတရားလွှတ်တော်ချုပ်ရုံး',
        'နိုင်ငံတော်ဖွဲ့စည်းပုံအခြေခံဥပဒေဆိုင်ရာခုံရုံး',
        'ပြည်ထောင်စုရွေးကောက်ပွဲကော်မရှင်ရုံး',
        'ပို့ဆောင်ရေးဝန်ကြီးဌာန',
        'ဒီဂျစ်တယ်ဖွံ့ဖြိုးတိုးတက်ရေးနှင့်ဆက်သွယ်ရေးဝန်ကြီးဌာန',
        'ကာကွယ်ရေးဝန်ကြီးဌာန',
        'ပြည်ထဲရေးဝန်ကြီးဌာန',
        'နိုင်ငံခြားရေးဝန်ကြီးဌာန',
        'အမျိုးသားစီမံကိန်း၊ ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန',
        'ဘဏ္ဍာရေးနှင့်အခွန်ဝန်ကြီးဌာန',
        'နယ်စပ်ရေးရာဝန်ကြီးဌာန',
        'တိုင်းရင်းသားလူမျိုးများရေးရာဝန်ကြီးဌာန',
        'ဥပဒေရေးရာဝန်ကြီးဌာန',
        'ပညာရေးဝန်ကြီးဌာန',
        'သိပ္ပံနှင့်နည်းပညာဝန်ကြီးဌာန',
        'ကျန်းမာရေးဝန်ကြီးဌာန',
        'အမျိုးသမီးရေးရာဝန်ကြီးဌာန',
        'ပြန်ကြားရေးဝန်ကြီးဌာန',
        'သာသနာရေးဝန်ကြီးဌာန',
        'ယဉ်ကျေးမှု၊ ဟိုတယ်နှင့် ခရီးသွားလာရေးဝန်ကြီးဌာန',
        'စိုက်ပျိုးရေး၊မွေးမြူရေးနှင့်ဆည်မြောင်းဝန်ကြီးဌာန',
        'သမဝါယမနှင့်ကျေးလက်ဖွံ့ဖြိုးရေးဝန်ကြီးဌာန',
        'သယံဇာတနှင့်သဘာဝပတ်ဝန်းကျင်ထိန်းသိမ်းရေးဝန်ကြီးဌာန',
        'လျှပ်စစ်နှင့်စွမ်းအင်ဝန်ကြီးဌာန',
        'စက်မှုနှင့်အသေးစား၊ အငယ်စား၊ အလတ်စားနှင့် စီးပွားရေးလုပ်ငန်းများ ဖွံ့ဖြိုးတိုးတက်ရေးဝန်ကြီးဌာန',
        'လူဝင်မှုကြီးကြပ်ရေးနှင့်ပြည်သူ့အင်အားဝန်ကြီးဌာန',
        'အလုပ်သမားဝန်ကြီးဌာန',
        'စီးပွားရေးနှင့်ကူးသန်းရောင်းဝယ်ရေးဝန်ကြီးဌာန',
        'အားကစားရေးရာဝန်ကြီးဌာန',
        'လူငယ်ရေးရာဝန်ကြီးဌာန',
        'ဆောက်လုပ်ရေးဝန်ကြီးဌာန',
        'လူမှုဝန်ထမ်း၊ကယ်ဆယ်ရေးနှင့်ပြန်လည်နေရာချထားရေးဝန်ကြီးဌာန',
        'ပြည်ထောင်စုစာရင်းစစ်ချုပ်ရုံး',
        'ပြည်ထောင်စုရာထူးဝန်အဖွဲ့',
        'နေပြည်တော်ကောင်စီ',
        'ကချင်ပြည်နယ်အစိုးရအဖွဲ့',
        'ကယားပြည်နယ်အစိုးရအဖွဲ့',
        'ကရင်ပြည်နယ်အစိုးရအဖွဲ့',
        'ချင်းပြည်နယ်အစိုးရအဖွဲ့',
        'စစ်ကိုင်းတိုင်းဒေသကြီးအစိုးရအဖွဲ့',
        'တနင်္သာရီတိုင်းဒေသကြီးအစိုးရအဖွဲ့',
        'ပဲခူးတိုင်းဒေသကြီးအစိုးရအဖွဲ့',
        'မကွေးတိုင်းဒေသကြီးအစိုးရအဖွဲ့',
        'မန္တလေးတိုင်းဒေသကြီးအစိုးရအဖွဲ့',
        'မွန်ပြည်နယ်အစိုးရအဖွဲ့',
        'ရခိုင်ပြည်နယ်အစိုးရအဖွဲ့',
        'ရန်ကုန်တိုင်းဒေသကြီးအစိုးရအဖွဲ့',
        'ရှမ်းပြည်နယ်အစိုးရအဖွဲ့',
        'ဧရာဝတီတိုင်းဒေသကြီးအစိုးရအဖွဲ့',
        'မြန်မာနိုင်ငံတော်ဗဟိုဘဏ်',
        'အဂတိလိုက်စားမှုတိုက်ဖျက်ရေးကော်မရှင်',
        'မြန်မာနိုင်ငံအမျိုးသားလူ့အခွင့်အရေးကော်မရှင်',
        'နေပြည်တော်စည်ပင်သာယာရေးကော်မတီ',
        'ရန်ကုန်မြို့တော်စည်ပင်သာယာရေးကော်မတီ',
        'မန္တလေးမြို့တော်စည်ပင်သာယာရေးကော်မတီ',
    ] as $min)
                                                    <option value="{{ $min }}"
                                                        {{ $letter->sender_department == $min ? 'selected' : '' }}>
                                                        {{ $min }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- ဌာနတွင်း Content -->
                                    <div class="tab-pane fade {{ $letter->sender_type == 'ဌာနတွင်း' ? 'show active' : '' }}"
                                        id="internal-content" role="tabpanel">
                                        <div class="form-group">
                                            <label>ဌာနတွင်း</label>
                                            <select id="case_income_internal_dept" name="case_income_internal_dept"
                                                class="form-control">
                                                <option value=""></option>
                                                @foreach (['မြန်မာနိုင်ငံရဲတပ်ဖွဲ့', 'အထွေထွေအုပ်ချုပ်ရေးဦးစီးဌာန', 'အထူးစုံစမ်းစစ်ဆေးရေးဦးစီးဌာန', 'အကျဉ်းဦးစီးဌာန', 'မီးသတ်ဦးစီးဌာန'] as $internal)
                                                    <option value="{{ $internal }}"
                                                        {{ $letter->sender_department == $internal ? 'selected' : '' }}>
                                                        {{ $internal }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- အခြား Content -->
                                    <div class="tab-pane fade {{ $letter->sender_type == 'အခြား' ? 'show active' : '' }}"
                                        id="other-content" role="tabpanel">
                                        <div class="form-group">
                                            <label>အခြား</label>
                                            <input type="text" id="case_income_other" name="case_income_other"
                                                class="form-control"
                                                value="{{ $letter->sender_type == 'အခြား' ? $letter->sender_department : '' }}"
                                                placeholder="ပေးပို့သူအမည် ရိုက်ထည့်ရန်">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ဝင်စာလက်ခံသည့်ဌာန (Department Model) -->
                            <div class="form-group mb-3">
                                <label>ဝင်စာလက်ခံသည့်ဌာန <span class="text-danger">*</span></label>
                                <select name="letter_action_dept" class="form-control" required>
                                    <option value="">ဌာနကို ရွေးချယ်ပါ</option>
                                    @foreach ($departments as $dept)
                                        <option value="{{ $dept->id }}"
                                            {{ $letter->letter_action_dept == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->deptName }} ({{ $dept->deptShortName }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label>ပေးပို့သည့်နည်းလမ်း <span class="text-danger">*</span></label>
                                <select name="sending_method" class="form-control" required>
                                    <option value="">ရွေးချယ်ပါ</option>
                                    <option value="လက်ပေးချော"
                                        {{ old('sending_method', $letter->sending_method) == 'လက်ပေးချော' ? 'selected' : '' }}>
                                        လက်ပေးချော</option>
                                    <option value="EDMS Mail ဖြင့်"
                                        {{ old('sending_method', $letter->sending_method) == 'EDMS Mail ဖြင့်' ? 'selected' : '' }}>
                                        EDMS Mail ဖြင့်</option>
                                        <option value="EDMS Workflow ဖြင့်"
                                        {{ old('sending_method', $letter->sending_method) == 'EDMS Workflow ဖြင့်' ? 'selected' : '' }}>
                                        EDMS Workflow ဖြင့်</option>
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label>ပေးပို့သောရက်စွဲ <span class="text-danger">*</span></label>
                                <input type="date" name="sender_date" class="form-control" required
                                    value="{{ old('sender_date', $letter->sender_date) }}">
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('letters.index') }}" class="btn btn-light px-4">Cancel</a>
                                <button type="submit" class="btn btn-primary px-4">ပြင်ဆင်မည်</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function() {
        $('#ministry-tab').on('click', function() {
            $('#sender_type').val('ဝန်ကြီးဌာန');
            $('#case_income_internal_dept').val('');
            $('#case_income_other').val('');
        });
        $('#internal-tab').on('click', function() {
            $('#sender_type').val('ဌာနတွင်း');
            $('#case_income_ministry').val('');
            $('#case_income_other').val('');
        });
        $('#other-tab').on('click', function() {
            $('#sender_type').val('အခြား');
            $('#case_income_ministry').val('');
            $('#case_income_internal_dept').val('');
        });
    });
</script>

@include('components.layouts.footer')
