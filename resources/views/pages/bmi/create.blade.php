@include('components.layouts.header')
@include('components.layouts.sidebar')

<div class="content-body">
    <div class="container-fluid">
        <div class="row page-titles mx-0">
            <div class="col-sm-12 p-md-0">
                <div class="welcome-text text-center">
                    <h2>ဝန်ထမ်း BMI အချက်အလက် အသစ်ထည့်သွင်းခြင်း</h2>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row my-3">
            <div class="col-xl-12 col-xxl-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('bmi.store') }}" method="POST" class="row g-3">
                            @csrf
                            <div class="col-md-3 form-group">
                                <label>ကိုယ်ပိုင်အမှတ်</label>
                                <input type="text" name="employee_id" class="form-control" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>အဆင့်</label>
                                <input type="text" name="rank" class="form-control" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>အမည်</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>ဌာန</label>
                                <input type="text" name="department" class="form-control" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label>အသက်</label>
                                <input type="number" name="age" class="form-control" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label>ကိုယ်အလေးချိန် (KG)</label>
                                <input type="number" step="0.01" name="weight" class="form-control" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label>အရပ် (ပေ - Feet)</label>
                                <input type="number" name="height_feet" class="form-control" placeholder="ဥပမာ - 5" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label>အရပ် (လက်မ - Inches)</label>
                                <input type="number" name="height_inches" class="form-control" placeholder="ဥပမာ - 7">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>မှတ်ချက် (ချန်လှပ်ထားနိုင်သည်)</label>
                                <input type="text" name="remark" class="form-control" placeholder="အလိုအလျောက်ပေါ်မည်">
                            </div>
                            <div class="col-md-12 text-end mt-3">
                                <a href="{{ route('bmi.index') }}" class="btn btn-secondary me-2">နောက်သို့</a>
                                <button type="submit" class="btn btn-success">သိမ်းဆည်းမည်</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('components.layouts.footer')