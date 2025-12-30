@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-title">✏️ Edit Notice Board</h1>
        </div>
    </section>

<style>
.page-title {
    font-size: 26px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 20px;
}

.notice-card {
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.08);
    overflow: hidden;
    max-width: 100%;
}

.notice-card-header {
    padding: 18px 25px;
    font-size: 18px;
    font-weight: 700;
    color: #fff;
    background: linear-gradient(135deg, #4f46e5, #06b6d4);
}

.notice-card-body {
    padding: 30px;
}

.notice-card-body .form-group {
    margin-bottom: 20px;
}

.notice-card-body label {
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
    display: block;
}

.notice-card-body .form-control {
    border-radius: 10px;
    padding: 12px 14px;
    border: 1px solid #e5e7eb;
    font-size: 14px;
}

.notice-card-body .form-control:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 2px rgba(99,102,241,0.2);
}

.btn-submit {
    background: linear-gradient(135deg, #4f46e5, #06b6d4);
    color: #fff;
    padding: 10px 26px;
    border-radius: 12px;
    border: none;
    font-weight: 600;
    transition: 0.2s;
}

.btn-submit:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}

.image-preview {
    max-width: 180px;
    margin-top: 10px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
}
</style>

    <section class="content">
        <div class="container-fluid">
            <div class="notice-card">

                <div class="notice-card-header">
                    Notice Information
                </div>

                <div class="notice-card-body">
                    <form method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label>Title *</label>
                            <input type="text" name="title" class="form-control"
                                   value="{{ $getRecord->title }}" required>
                        </div>

                        <div class="form-group">
                            <label>Notice Date *</label>
                            <input type="date" name="notice_date" class="form-control"
                                   value="{{ $getRecord->notice_date }}" required>
                        </div>

                        <div class="form-group">
                            <label>Publish Date *</label>
                            <input type="date" name="publish_date" class="form-control"
                                   value="{{ $getRecord->publish_date }}" required>
                        </div>

                        <div class="form-group">
                            <label>Message</label>
                            <textarea id="compose-textarea" name="message"
                                    class="form-control" style="height:300px">
                                {{ $getRecord->message }}
                            </textarea>
                        </div>

                         @php
                            $message_to_student = $getRecord->getMessageToSingle($getRecord->id, 3);
                            $message_to_parent = $getRecord->getMessageToSingle($getRecord->id, 4);
                            $message_to_teacher = $getRecord->getMessageToSingle($getRecord->id, 2);
                        @endphp

                        <div class="form-group">
                            <label style="display:block;">Message To</label>
                            <label style="margin-right:50px;">
                                <input {{!empty($message_to_student) ? 'checked' : '' }} type="checkbox" value="3" name="message_to[]">
                                Student
                            </label>
                            <label style="margin-right:50px;">
                                <input {{!empty($message_to_parent) ? 'checked' : '' }} type="checkbox" value="4" name="message_to[]">
                                Parent
                        </label>
                            <label>
                                <input {{!empty($message_to_teacher) ? 'checked' : '' }} type="checkbox" value="2" name="message_to[]">
                                Teacher
                            </label>
                        </div>


                        <div class="form-group">
                            <label>Event Image</label>
                            <input type="file" name="event_image" class="form-control">
                            @if($getRecord->getEventImage())
                                <img src="{{ $getRecord->getEventImage() }}" class="image-preview">
                            @endif
                        </div>

                        <div class="form-group">
                            <label>Table Image</label>
                            <input type="file" name="table_image" class="form-control">
                            @if($getRecord->getTableImage())
                                <img src="{{ $getRecord->getTableImage() }}" class="image-preview" style="max-width:120px;">
                            @endif
                        </div>

                        <div class="text-right mt-4">
                            <button type="submit" class="btn-submit">Update</button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </section>
</div>
@endsection


@section('script')
<script src="{{ url('public/dist/plugins/summernote/summernote-bs4.min.js') }}"></script>

<script>
$(function () {
    $('#compose-textarea').summernote({ height: 200 });
});

// EVENT IMAGE PREVIEW
document.getElementById('eventImageInput').addEventListener('change', function(e){
    const preview = document.getElementById('eventImagePreview');
    const file = e.target.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = () => {
            preview.src = reader.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});

// TABLE IMAGE PREVIEW
document.getElementById('tableImageInput').addEventListener('change', function(e){
    const preview = document.getElementById('tableImagePreview');
    const file = e.target.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = () => {
            preview.src = reader.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});
</script>
@endsection
