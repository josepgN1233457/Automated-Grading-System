@extends('layouts.app')
@section('content')

<style>
/* Same purple theme */
.page-header-title { font-weight: 700; font-size: 28px; color: #4a148c; }
.video-card {
    border: none; border-radius: 20px; background: #ffffff;
    box-shadow: 0px 8px 25px rgba(76, 0, 130, 0.20);
}
.video-card:hover {
    transform: translateY(-4px);
    box-shadow: 0px 16px 30px rgba(76, 0, 130, 0.30);
}
.video-card .card-header {
    background: linear-gradient(135deg, #4a148c, #6a1b9a, #7e57c2);
    color: white !important;
    border-radius: 20px 20px 0 0;
    padding: 25px 20px;
}
.form-control {
    height: 48px; border-radius: 10px; border: 1px solid #d1c4e9;
}
.form-control:focus {
    border-color: #7e57c2; box-shadow: 0 0 8px rgba(126,87,194,.40);
}
label { font-weight: 600; color:#4a148c; }
.btn-primary {
    background: linear-gradient(135deg,#4a148c,#6a1b9a);
    border: none; padding:12px 20px; border-radius:10px; font-weight:600;
}
.btn-primary:hover {
    background: linear-gradient(135deg,#311b92,#4a148c);
}
.current-video {
    width: 100%; max-width: 320px; border-radius: 10px; margin-top: 10px;
    border: 3px solid #7e57c2;
}
</style>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">🎬 Edit Video</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-12">

                    @include('_message')

                    <div class="card video-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Update Video Details</h3>
                        </div>

                        <form method="post" action="{{ url('admin/video/update/'.$getRecord->id) }}" enctype="multipart/form-data">
                            @csrf

                            <div class="card-body">

                                <div class="row">

                                    <div class="form-group col-md-12">
                                        <label>Video Title</label>
                                        <input type="text" class="form-control"
                                               name="title"
                                               value="{{ old('title', $getRecord->title) }}">
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label>Current Video</label>
                                        @if($getRecord->video)
                                            <video src="{{ url('upload/video/'.$getRecord->video) }}" controls class="current-video"></video>
                                        @endif
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label>Replace Video (optional)</label>
                                        <input type="file" class="form-control mt-2" name="video">
                                        <small class="text-muted">Upload only if you want to replace the current video.</small>
                                    </div>

                                </div>

                            </div>

                            <div class="card-footer text-end">
                                <button class="btn btn-primary px-4">Save Changes</button>
                            </div>

                        </form>

                    </div>

                </div>
            </div>

        </div>
    </section>

</div>

@endsection
