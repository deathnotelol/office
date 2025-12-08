@include('components.layouts.header')
@include('components.layouts.sidebar')

<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body">
    <div class="container-fluid">
        <div class="row page-titles mx-0">
            <div class="col-sm-12 p-md-0">
                <div class="welcome-text text-center">
                    <h2>ပြည်ထဲရေးဝန်ကြီးဌာန၊ ဝန်ကြီးရုံး၊ Internet သတင်းများ</h2>
                </div>
            </div>
        </div>
        <!-- row -->
        <div class="row">
            <div class="col-xl-12 col-xxl-12">
                <form action="{{ route('facebook-posts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if ($errors->any())
                        <div>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="card">
                        <div class="card-body">
                            <div class="basic-form">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="exampleFormControlSelect1">Logo</label>
                                            <input type="file" class="form-control form-control-lg" name="logo"
                                                value="{{ old('logo') }}">
                                            @error('logo')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleFormControlSelect1">Image</label>
                                            <input type="file" class="form-control form-control-lg" name="image">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleFormControlSelect1">Title</label>
                                            <input type="text" class="form-control form-control-lg"
                                                placeholder="Title" name="title">
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleFormControlSelect1">Content</label>
                                            <textarea name="content" id="" class="form-control form-control-lg" rows="10"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-lg btn-success p-3" type="submit">Submit</button>
                    <a class="btn btn-secondary btn-lg p-3" href="{{ route('facebook-posts.index') }}">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>



<!--**********************************
            Content body end
        ***********************************-->

@include('components.layouts.footer')
