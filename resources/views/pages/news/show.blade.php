@include('components.layouts.header')
@include('components.layouts.sidebar')

<div class="content-body">
    <div class="container-fluid">
        <div class="row page-titles mx-0">
            <div class="col-sm-12 p-md-0">
                <div class="welcome-text text-center">
                    <h2>Internet သတင်းများ</h2>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-10 col-xxl-10">
                <div class="card">
                    <div class="card-body text-left">
                        @if ($facebookPost->logo)
                            <div class="mb-3">
                                <img src="{{ asset('public/storage/' . $facebookPost->logo) }}" width="100">
                            </div>
                        @endif
                            <div class="mb-3">
                                <h3 class="mt-4">{{ $facebookPost->title }}</h3>
                            </div>

                        @if ($facebookPost->image)
                            <div class="mb-3 text-center">
                                <img src="{{ asset('public/storage/' . $facebookPost->image) }}" width="384" height="240">
                            </div>
                        @endif

                        
                        <p class="mt-3 text-justify">{{ $facebookPost->content }}</p>

                        <a href="{{ route('facebook-posts.index') }}" class="btn btn-secondary mt-4">Back to list</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('components.layouts.footer')
