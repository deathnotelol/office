@include('components.layouts.header')
@include('components.layouts.sidebar')

<div class="content-body">
    <div class="container-fluid">
        <div class="row page-titles mx-0">
            <div class="col-sm-12 p-md-0">
                <div class="welcome-text text-center">
                    <h2>ဖေ့စ်ဘွတ်ခ်ပို့စ်တည်းဖြတ်ခြင်း</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12 col-xxl-12">
                <form action="{{ route('facebook-posts.update', $facebookPost->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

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
                                            <label>Current Logo</label><br>
                                            @if ($facebookPost->logo)
                                                <img src="{{ asset('public/storage/' . $facebookPost->logo) }}" width="80"
                                                    class="mb-2">
                                            @endif
                                            <input type="file" class="form-control form-control-lg" name="logo">
                                        </div>

                                        <div class="form-group">
                                            <label>Current Image</label><br>
                                            @if ($facebookPost->image)
                                                <img src="{{ asset('public/storage/' . $facebookPost->image) }}" width="80"
                                                    class="mb-2">
                                            @endif
                                            <input type="file" class="form-control form-control-lg" name="image">
                                        </div>

                                        <div class="form-group">
                                            <label>Title</label>
                                            <input type="text" class="form-control form-control-lg" name="title"
                                                value="{{ old('title', $facebookPost->title) }}" required>
                                        </div>

                                        <div class="form-group">
                                            <label>Content</label>
                                            <textarea name="content" class="form-control form-control-lg" rows="10" required>{{ old('content', $facebookPost->content) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button class="btn btn-lg btn-primary p-3" type="submit">Update</button>
                    <a class="btn btn-secondary btn-lg p-3" href="{{ route('facebook-posts.index') }}">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>

@include('components.layouts.footer')
