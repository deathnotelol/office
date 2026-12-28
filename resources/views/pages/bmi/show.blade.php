@include('components.layouts.header')
@include('components.layouts.sidebar')

<div class="content-body">
    <div class="container-fluid">
        <div class="row page-titles mx-0">
            <div class="col-sm-12 p-md-0">
                <div class="welcome-text text-center">
                    <h2>ဝန်ထမ်း BMI အသေးစိတ် အချက်အလက်</h2>
                </div>
            </div>
        </div>

        <div class="row my-3">
            <div class="col-xl-12 col-xxl-12">
                <div class="card">
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 30%;">ကိုယ်ပိုင်အမှတ်</th>
                                <td>{{ $bmi->employee_id }}</td>
                            </tr>
                            <tr>
                                <th>အဆင့်</th>
                                <td>{{ $bmi->rank }}</td>
                            </tr>
                            <tr>
                                <th>အမည်</th>
                                <td>{{ $bmi->name }}</td>
                            </tr>
                            <tr>
                                <th>ဌာန</th>
                                <td>{{ $bmi->department }}</td>
                            </tr>
                            <tr>
                                <th>အသက်</th>
                                <td>{{ $bmi->age }} နှစ်</td>
                            </tr>
                            <tr>
                                <th>ကိုယ်အလေးချိန်</th>
                                <td>{{ $bmi->weight }} KG</td>
                            </tr>
                            <tr>
                                <th>အရပ်အမြင့်</th>
                                <td>{{ $bmi->height_feet }} ပေ {{ $bmi->height_inches }} လက်မ</td>
                            </tr>
                            <tr>
                                <th>BMI တန်ဖိုး</th>
                                <td><strong>{{ $bmi->bmi }}</strong></td>
                            </tr>
                            <tr>
                                <th>ကိုယ်အလေးချိန် ပို/လို အခြေအနေ</th>
                                <td>
                                    @if(isset($bmi->weight_diff))
                                        @if($bmi->weight_diff > 0)
                                            <span class="text-danger fw-bold">ပုံမှန်ထက် {{ $bmi->weight_diff }} KG ပိုနေပါသည် (ဝိတ်ချရန် လိုအပ်သည်)</span>
                                        @elseif($bmi->weight_diff < 0)
                                            <span class="text-warning fw-bold">ပုံမှန်ထက် {{ abs($bmi->weight_diff) }} KG လိုနေပါသည် (ဝိတ်တက်ရန် လိုအပ်သည်)</span>
                                        @else
                                            <span class="text-success fw-bold">ကိုယ်အလေးချိန် အလွန်စံချိန်မီပြီး ပုံမှန်ဖြစ်ပါသည်</span>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>မှတ်ချက်</th>
                                <td>{{ $bmi->remark }}</td>
                            </tr>
                            <tr>
                                <th>မှတ်တမ်းတင်သည့်အချိန်</th>
                                <td>{{ $bmi->created_at }}</td>
                            </tr>
                        </table>
                        <div class="mt-3">
                            <a href="{{ route('bmi.index') }}" class="btn btn-secondary">နောက်သို့</a>
                            <a href="{{ route('bmi.edit', $bmi->id) }}" class="btn btn-primary">ပြင်ဆင်ရန်</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('components.layouts.footer')