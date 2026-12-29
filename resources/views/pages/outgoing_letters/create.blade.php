@include('components.layouts.header')
@include('components.layouts.sidebar')

<div class="content-body">
    <div class="container-fluid">
        <!-- Page Title -->
        <div class="row page-titles mx-0">
            <div class="col-sm-12 p-md-0">
                <div class="welcome-text">
                    <h2>ထွက်စာမှတ်ပုံတင်ခြင်း</h2>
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

        <form action="{{ route('outgoing-letters.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <!-- ဘယ်ဘက်ခြမ်း -->
                <div class="col-xl-7 col-xxl-7">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-danger">* are required fields.</p>

                            <div class="form-group mb-3">
                                <label>ထွက်စာမှတ်ပုံတင်အမှတ် <span class="text-danger">*</span></label>
                                <input type="text" name="registration_no" class="form-control" required
                                    value="{{ old('registration_no') }}">
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group mb-3">
                                    <label>ပေးပို့သည့်ရက်စွဲ <span class="text-danger">*</span></label>
                                    <input type="date" name="sent_date" class="form-control" required
                                        value="{{ old('sent_date', date('Y-m-d')) }}">
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label>အချိန် <span class="text-danger">*</span></label>
                                    <input type="time" name="sent_time" class="form-control" required
                                        value="{{ old('sent_time', \Carbon\Carbon::now('Asia/Yangon')->format('H:i')) }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group mb-3">
                                    <label>စာမှတ် <span class="text-danger">*</span></label>
                                    <input type="text" name="letter_no" class="form-control" required
                                        value="{{ old('letter_no') }}">
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label>စာရက်စွဲ <span class="text-danger">*</span></label>
                                    <input type="date" name="letter_date" class="form-control" required
                                        value="{{ old('letter_date', date('Y-m-d')) }}">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group mb-3">
                                    <label>လုံခြုံမှုအဆင့်အတန်း <span class="text-danger">*</span></label>
                                    <select name="security_level" class="form-control" required>
                                        <option value="ရိုးရိုး">ရိုးရိုး</option>
                                        <option value="ကန့်သတ်">ကန့်သတ်</option>
                                        <option value="အတွင်းရေး">အတွင်းရေး</option>
                                        <option value="လျှို့ဝှက်">လျှို့ဝှက်</option>
                                        <option value="ထိပ်တန်းလျှို့ဝှက်">ထိပ်တန်းလျှို့ဝှက်</option>
                                    </select>
                                </div>
                                <div class="col-md-6 form-group mb-3">
                                    <label>ဦးစားပေးအဆင့်အတန်း <span class="text-danger">*</span></label>
                                    <select name="priority_level" class="form-control" required>
                                        <option value="ရိုးရိုး">ရိုးရိုး</option>
                                        <option value="အရေးကြီး">အရေးကြီး</option>
                                        <option value="အမြန်">အမြန်</option>
                                        <option value="ချက်ချင်း">ချက်ချင်း</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label>အကြောင်းအရာ <span class="text-danger">*</span></label>
                                <textarea name="subject" class="form-control" rows="4" required>{{ old('subject') }}</textarea>
                            </div>

                            <div class="form-group mb-3">
                                <label>မှတ်ချက် (Optional)</label>
                                <textarea name="remarks" class="form-control" rows="2">{{ old('remarks') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ညာဘက်ခြမ်း -->
                <div class="col-xl-5 col-xxl-5">
                    <div class="card">
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label>File <span class="text-danger">*</span></label>
                                <input type="file" name="letter_file" class="form-control" required>
                                <small class="text-muted">PDF, DOC, DOCX, JPG, PNG (Max: 10MB)</small>
                            </div>

                            <div class="form-group mb-3">
                                <label>Password (Optional)</label>
                                <input type="password" name="file_password" class="form-control" placeholder="Password">
                            </div>

                            <!-- စာထုတ်ပေးသည့်ဌာန -->
                            <div class="form-group mb-3">
                                <label>စာထုတ်ပေးသည့်ဌာန <span class="text-danger">*</span></label>
                                <select name="from_dept_id" class="form-control" required>
                                    <option value="">ဌာနကို ရွေးချယ်ပါ</option>
                                    @foreach ($departments as $dept)
                                        <option value="{{ $dept->id }}"
                                            {{ old('from_dept_id') == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->deptName }} ({{ $dept->deptShortName }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- လက်ခံမည့်သူ Tabs -->
                            <div class="form-group mb-3">
                                <label>လက်ခံမည့်သူ / ပေးပို့မည့်ဌာန <span class="text-danger">*</span></label>
                                <ul class="nav nav-pills mb-3" id="receiverTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="ministry-tab" data-bs-toggle="pill"
                                            data-bs-target="#ministry-content" type="button"
                                            role="tab">ဝန်ကြီးဌာန</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="internal-tab" data-bs-toggle="pill"
                                            data-bs-target="#internal-content" type="button"
                                            role="tab">ဌာနတွင်း</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="other-tab" data-bs-toggle="pill"
                                            data-bs-target="#other-content" type="button"
                                            role="tab">အခြား</button>
                                    </li>
                                </ul>

                                <input type="hidden" name="receiver_type" id="receiver_type" value="ဝန်ကြီးဌာန">

                                <div class="tab-content" id="receiverTabContent">
                                    <!-- ဝန်ကြီးဌာန Content -->
                                    <div class="tab-pane fade show active" id="ministry-content" role="tabpanel">
                                        <div class="form-group">
                                            <label>ဝန်ကြီးဌာန (Multiple ရွေးနိုင်သည်) <span
                                                    class="text-danger">*</span></label>
                                            <select id="receiver_ministry" name="receiver_ministry[]"
                                                class="form-control select2" multiple>
                                                <option value=""></option>
                                                <option value="နိုင်ငံတော်သမ္မတရုံး">နိုင်ငံတော်သမ္မတရုံး</option>
                                                <option value="ပြည်ထောင်စုအစိုးရအဖွဲ့ရုံး">ပြည်ထောင်စုအစိုးရအဖွဲ့ရုံး
                                                </option>
                                                <option value="ပြည်ထောင်စုလွှတ်တော်ရုံး">ပြည်ထောင်စုလွှတ်တော်ရုံး
                                                </option>
                                                <option value="ပြည်သူ့လွှတ်တော်ရုံး">ပြည်သူ့လွှတ်တော်ရုံး</option>
                                                <option value="အမျိုးသားလွှတ်တော်ရုံး">အမျိုးသားလွှတ်တော်ရုံး</option>
                                                <option value="ပြည်ထောင်စုတရားလွှတ်တော်ချုပ်ရုံး">
                                                    ပြည်ထောင်စုတရားလွှတ်တော်ချုပ်ရုံး</option>
                                                <option value="နိုင်ငံတော်ဖွဲ့စည်းပုံအခြေခံဥပဒေဆိုင်ရာခုံရုံး">
                                                    နိုင်ငံတော်ဖွဲ့စည်းပုံအခြေခံဥပဒေဆိုင်ရာခုံရုံး</option>
                                                <option value="ပြည်ထောင်စုရွေးကောက်ပွဲကော်မရှင်ရုံး">
                                                    ပြည်ထောင်စုရွေးကောက်ပွဲကော်မရှင်ရုံး</option>
                                                <option value="ပို့ဆောင်ရေးဝန်ကြီးဌာန">ပို့ဆောင်ရေးဝန်ကြီးဌာန</option>
                                                <option value="ဒီဂျစ်တယ်ဖွံ့ဖြိုးတိုးတက်ရေးနှင့်ဆက်သွယ်ရေးဝန်ကြီးဌာန">
                                                    ဒီဂျစ်တယ်ဖွံ့ဖြိုးတိုးတက်ရေးနှင့်ဆက်သွယ်ရေးဝန်ကြီးဌာန</option>
                                                <option value="ကာကွယ်ရေးဝန်ကြီးဌာန">ကာကွယ်ရေးဝန်ကြီးဌာန</option>
                                                <option value="ပြည်ထဲရေးဝန်ကြီးဌာန">ပြည်ထဲရေးဝန်ကြီးဌာန</option>
                                                <option value="နိုင်ငံခြားရေးဝန်ကြီးဌာန">နိုင်ငံခြားရေးဝန်ကြီးဌာန
                                                </option>
                                                <option
                                                    value="အမျိုးသားစီမံကိန်း၊ ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန">
                                                    အမျိုးသားစီမံကိန်း၊
                                                    ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေးဝန်ကြီးဌာန
                                                </option>
                                                <option value="ဘဏ္ဍာရေးနှင့်အခွန်ဝန်ကြီးဌာန">
                                                    ဘဏ္ဍာရေးနှင့်အခွန်ဝန်ကြီးဌာန</option>
                                                <option value="နယ်စပ်ရေးရာဝန်ကြီးဌာန">နယ်စပ်ရေးရာဝန်ကြီးဌာန</option>
                                                <option value="တိုင်းရင်းသားလူမျိုးများရေးရာဝန်ကြီးဌာန">
                                                    တိုင်းရင်းသားလူမျိုးများရေးရာဝန်ကြီးဌာန</option>
                                                <option value="ဥပဒေရေးရာဝန်ကြီးဌာန">ဥပဒေရေးရာဝန်ကြီးဌာန</option>
                                                <option value="ပညာရေးဝန်ကြီးဌာန">ပညာရေးဝန်ကြီးဌာန</option>
                                                <option value="သိပ္ပံနှင့်နည်းပညာဝန်ကြီးဌာန">
                                                    သိပ္ပံနှင့်နည်းပညာဝန်ကြီးဌာန</option>
                                                <option value="ကျန်းမာရေးဝန်ကြီးဌာန">ကျန်းမာရေးဝန်ကြီးဌာန</option>
                                                <option value="အမျိုးသမီးရေးရာဝန်ကြီးဌာန">အမျိုးသမီးရေးရာဝန်ကြီးဌာန
                                                </option>
                                                <option value="ပြန်ကြားရေးဝန်ကြီးဌာန">ပြန်ကြားရေးဝန်ကြီးဌာန</option>
                                                <option value="သာသနာရေးဝန်ကြီးဌာန">သာသနာရေးဝန်ကြီးဌာန</option>
                                                <option value="ယဉ်ကျေးမှု၊ ဟိုတယ်နှင့် ခရီးသွားလာရေးဝန်ကြီးဌာန">
                                                    ယဉ်ကျေးမှု၊ ဟိုတယ်နှင့် ခရီးသွားလာရေးဝန်ကြီးဌာန</option>
                                                <option value="စိုက်ပျိုးရေး၊မွေးမြူရေးနှင့်ဆည်မြောင်းဝန်ကြီးဌာန">
                                                    စိုက်ပျိုးရေး၊မွေးမြူရေးနှင့်ဆည်မြောင်းဝန်ကြီးဌာန</option>
                                                <option value="သမဝါယမနှင့်ကျေးလက်ဖွံ့ဖြိုးရေးဝန်ကြီးဌာန">
                                                    သမဝါယမနှင့်ကျေးလက်ဖွံ့ဖြိုးရေးဝန်ကြီးဌာန</option>
                                                <option value="သယံဇာတနှင့်သဘာဝပတ်ဝန်းကျင်ထိန်းသိမ်းရေးဝန်ကြီးဌာန">
                                                    သယံဇာတနှင့်သဘာဝပတ်ဝန်းကျင်ထိန်းသိမ်းရေးဝန်ကြီးဌာန</option>
                                                <option value="လျှပ်စစ်နှင့်စွမ်းအင်ဝန်ကြီးဌာန">
                                                    လျှပ်စစ်နှင့်စွမ်းအင်ဝန်ကြီးဌာန</option>
                                                <option
                                                    value="စက်မှုနှင့်အသေးစား၊ အငယ်စား၊ အလတ်စားနှင့် စီးပွားရေးလုပ်ငန်းများ ဖွံ့ဖြိုးတိုးတက်ရေးဝန်ကြီးဌာန">
                                                    စက်မှုနှင့်အသေးစား၊ အငယ်စား၊ အလတ်စားနှင့် စီးပွားရေးလုပ်ငန်းများ
                                                    ဖွံ့ဖြိုးတိုးတက်ရေးဝန်ကြီးဌာန</option>
                                                <option value="လူဝင်မှုကြီးကြပ်ရေးနှင့်ပြည်သူ့အင်အားဝန်ကြီးဌာန">
                                                    လူဝင်မှုကြီးကြပ်ရေးနှင့်ပြည်သူ့အင်အားဝန်ကြီးဌာန</option>
                                                <option value="အလုပ်သမားဝန်ကြီးဌာန">အလုပ်သမားဝန်ကြီးဌာန</option>
                                                <option value="စီးပွားရေးနှင့်ကူးသန်းရောင်းဝယ်ရေးဝန်ကြီးဌာန">
                                                    စီးပွားရေးနှင့်ကူးသန်းရောင်းဝယ်ရေးဝန်ကြီးဌာန</option>
                                                <option value="အားကစားရေးရာဝန်ကြီးဌာန">အားကစားရေးရာဝန်ကြီးဌာန</option>
                                                <option value="လူငယ်ရေးရာဝန်ကြီးဌာန">လူငယ်ရေးရာဝန်ကြီးဌာန</option>
                                                <option value="ဆောက်လုပ်ရေးဝန်ကြီးဌာန">ဆောက်လုပ်ရေးဝန်ကြီးဌာန</option>
                                                <option
                                                    value="လူမှုဝန်ထမ်း၊ကယ်ဆယ်ရေးနှင့်ပြန်လည်နေရာချထားရေးဝန်ကြီးဌာန">
                                                    လူမှုဝန်ထမ်း၊ကယ်ဆယ်ရေးနှင့်ပြန်လည်နေရာချထားရေးဝန်ကြီးဌာန</option>
                                                <option value="ပြည်ထောင်စုစာရင်းစစ်ချုပ်ရုံး">
                                                    ပြည်ထောင်စုစာရင်းစစ်ချုပ်ရုံး</option>
                                                <option value="ပြည်ထောင်စုရာထူးဝန်အဖွဲ့">ပြည်ထောင်စုရာထူးဝန်အဖွဲ့
                                                </option>
                                                <option value="နေပြည်တော်ကောင်စီ">နေပြည်တော်ကောင်စီ</option>
                                                <option value="ကချင်ပြည်နယ်အစိုးရအဖွဲ့">ကချင်ပြည်နယ်အစိုးရအဖွဲ့
                                                </option>
                                                <option value="ကယားပြည်နယ်အစိုးရအဖွဲ့">ကယားပြည်နယ်အစိုးရအဖွဲ့</option>
                                                <option value="ကရင်ပြည်နယ်အစိုးရအဖွဲ့">ကရင်ပြည်နယ်အစိုးရအဖွဲ့</option>
                                                <option value="ချင်းပြည်နယ်အစိုးရအဖွဲ့">ချင်းပြည်နယ်အစိုးရအဖွဲ့
                                                </option>
                                                <option value="စစ်ကိုင်းတိုင်းဒေသကြီးအစိုးရအဖွဲ့">
                                                    စစ်ကိုင်းတိုင်းဒေသကြီးအစိုးရအဖွဲ့</option>
                                                <option value="တနင်္သာရီတိုင်းဒေသကြီးအစိုးရအဖွဲ့">
                                                    တနင်္သာရီတိုင်းဒေသကြီးအစိုးရအဖွဲ့</option>
                                                <option value="ပဲခူးတိုင်းဒေသကြီးအစိုးရအဖွဲ့">
                                                    ပဲခူးတိုင်းဒေသကြီးအစိုးရအဖွဲ့</option>
                                                <option value="မကွေးတိုင်းဒေသကြီးအစိုးရအဖွဲ့">
                                                    မကွေးတိုင်းဒေသကြီးအစိုးရအဖွဲ့</option>
                                                <option value="မန္တလေးတိုင်းဒေသကြီးအစိုးရအဖွဲ့">
                                                    မန္တလေးတိုင်းဒေသကြီးအစိုးရအဖွဲ့</option>
                                                <option value="မွန်ပြည်နယ်အစိုးရအဖွဲ့">မွန်ပြည်နယ်အစိုးရအဖွဲ့</option>
                                                <option value="ရခိုင်ပြည်နယ်အစိုးရအဖွဲ့">ရခိုင်ပြည်နယ်အစိုးရအဖွဲ့
                                                </option>
                                                <option value="ရန်ကုန်တိုင်းဒေသကြီးအစိုးရအဖွဲ့">
                                                    ရန်ကုန်တိုင်းဒေသကြီးအစိုးရအဖွဲ့</option>
                                                <option value="ရှမ်းပြည်နယ်အစိုးရအဖွဲ့">ရှမ်းပြည်နယ်အစိုးရအဖွဲ့
                                                </option>
                                                <option value="ဧရာဝတီတိုင်းဒေသကြီးအစိုးရအဖွဲ့">
                                                    ဧရာဝတီတိုင်းဒေသကြီးအစိုးရအဖွဲ့</option>
                                                <option value="မြန်မာနိုင်ငံတော်ဗဟိုဘဏ်">မြန်မာနိုင်ငံတော်ဗဟိုဘဏ်
                                                </option>
                                                <option value="အဂတိလိုက်စားမှုတိုက်ဖျက်ရေးကော်မရှင်">
                                                    အဂတိလိုက်စားမှုတိုက်ဖျက်ရေးကော်မရှင်</option>
                                                <option value="မြန်မာနိုင်ငံအမျိုးသားလူ့အခွင့်အရေးကော်မရှင်">
                                                    မြန်မာနိုင်ငံအမျိုးသားလူ့အခွင့်အရေးကော်မရှင်</option>
                                                <option value="နေပြည်တော်စည်ပင်သာယာရေးကော်မတီ">
                                                    နေပြည်တော်စည်ပင်သာယာရေးကော်မတီ</option>
                                                <option value="ရန်ကုန်မြို့တော်စည်ပင်သာယာရေးကော်မတီ">
                                                    ရန်ကုန်မြို့တော်စည်ပင်သာယာရေးကော်မတီ</option>
                                                <option value="မန္တလေးမြို့တော်စည်ပင်သာယာရေးကော်မတီ">
                                                    မန္တလေးမြို့တော်စည်ပင်သာယာရေးကော်မတီ</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- ဌာနတွင်း Content -->
                                    <div class="tab-pane fade" id="internal-content" role="tabpanel">
                                        <div class="form-group">
                                            <label>ဌာနတွင်း (Multiple ရွေးနိုင်သည်) <span
                                                    class="text-danger">*</span></label>
                                            <select id="receiver_internal_dept" name="receiver_internal_dept[]"
                                                class="form-control select2" multiple>
                                                <option value=""></option>
                                                <option value="မြန်မာနိုင်ငံရဲတပ်ဖွဲ့">မြန်မာနိုင်ငံရဲတပ်ဖွဲ့</option>
                                                <option value="အထွေထွေအုပ်ချုပ်ရေးဦးစီးဌာန">အထွေထွေအုပ်ချုပ်ရေးဦးစီးဌာန
                                                </option>
                                                <option value="အထူးစုံစမ်းစစ်ဆေးရေးဦးစီးဌာန">
                                                    အထူးစုံစမ်းစစ်ဆေးရေးဦးစီးဌာန</option>
                                                <option value="အကျဉ်းဦးစီးဌာန">အကျဉ်းဦးစီးဌာန</option>
                                                <option value="မီးသတ်ဦးစီးဌာန">မီးသတ်ဦးစီးဌာန</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- အခြား Content -->
                                    <div class="tab-pane fade" id="other-content" role="tabpanel">
                                        <div class="form-group">
                                            <label>အခြား (တစ်ခုထက်ပိုပါက comma သို့မဟုတ် line ခွဲရေးပါ) <span
                                                    class="text-danger">*</span></label>
                                            <textarea id="receiver_other" name="receiver_other" class="form-control" rows="3"
                                                placeholder="ဥပမာ - ကော်မတီ, ဦးစီးကော်မတီ"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label>ပေးပို့သည့်နည်းလမ်း <span class="text-danger">*</span></label>
                                <select name="sending_method" class="form-control" required>
                                    <option value="">ရွေးချယ်ပါ</option>
                                    <option value="လက်ပေးချော">လက်ပေးချော</option>
                                    <option value="EDMS Mail ဖြင့်">EDMS Mail ဖြင့်</option>
                                    <option value="EDMS Workflow ဖြင့်">EDMS Workflow ဖြင့်</option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('outgoing-letters.index') }}" class="btn btn-light px-4">Cancel</a>
                                <button type="submit" class="btn btn-primary px-4">ထွက်စာမှတ်ပုံတင်မည်</button>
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
        ('#ministry-tab').on('click', function() {
            $('#receiver_type').val('ဝန်ကြီးဌာန');
            $('#receiver_internal_dept').val(null).trigger('change');
            $('#receiver_other').val('');
        });
        $('#internal-tab').on('click', function() {
            $('#receiver_type').val('ဌာနတွင်း');
            $('#receiver_ministry').val(null).trigger('change');
            $('#receiver_other').val('');
        });
        $('#other-tab').on('click', function() {
            $('#receiver_type').val('အခြား');
            $('#receiver_ministry').val(null).trigger('change');
            $('#receiver_internal_dept').val(null).trigger('change');
        });
    });
</script>

@include('components.layouts.footer')
