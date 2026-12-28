@include('components.layouts.header')
@include('components.layouts.sidebar')

<div class="content-body">
    <div class="container-fluid">
        <div class="row page-titles mx-0">
            <div class="col-sm-12 p-md-0">
                <div class="welcome-text text-center">
                    <h2>ဝန်ထမ်း BMI အချက်အလက် ပြင်ဆင်ခြင်း</h2>
                </div>
            </div>
        </div>

        <div class="row my-3">
            <div class="col-xl-12 col-xxl-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('bmi.update', $bmi->id) }}" method="POST" class="row g-3">
                            @csrf
                            @method('PUT')
                            <div class="col-md-3 form-group">
                                <label>ကိုယ်ပိုင်အမှတ်</label>
                                <input type="text" name="employee_id" value="{{ $bmi->employee_id }}" class="form-control" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>အဆင့်</label>
                                <input type="text" name="rank" value="{{ $bmi->rank }}" class="form-control" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>အမည်</label>
                                <input type="text" name="name" value="{{ $bmi->name }}" class="form-control" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>ဌာန</label>
                                <input type="text" name="department" value="{{ $bmi->department }}" class="form-control" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label>အသက်</label>
                                <input type="number" name="age" value="{{ $bmi->age }}" class="form-control" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label>ကိုယ်အလေးချိန် (KG)</label>
                                <input type="number" step="0.01" name="weight" value="{{ $bmi->weight }}" class="form-control" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label>အရပ် (ပေ - Feet)</label>
                                <input type="number" name="height_feet" value="{{ $bmi->height_feet }}" class="form-control" required>
                            </div>
                            <div class="col-md-2 form-group">
                                <label>အရပ် (လက်မ - Inches)</label>
                                <input type="number" name="height_inches" value="{{ $bmi->height_inches }}" class="form-control">
                            </div>
                            <div class="col-md-4 form-group">
                                <label>မှတ်ချက်</label>
                                <input type="text" name="remark" value="{{ $bmi->remark }}" class="form-control">
                            </div>
                            <div class="col-md-12 text-end mt-3">
                                <a href="{{ route('bmi.index') }}" class="btn btn-secondary me-2">နောက်သို့</a>
                                <button type="submit" class="btn btn-primary">ပြင်ဆင်မည်</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('components.layouts.footer')