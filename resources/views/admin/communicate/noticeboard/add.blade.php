@extends('layouts.app')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-title">📝 Add New Notice Board</h1>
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
.message-to-column {
    display: flex;
    flex-direction: column;
    gap: 10px; /* space between each checkbox */
}

.message-to-column label {
    display: flex;
    align-items: center;
    font-weight: 500;
    cursor: pointer;
}

.message-to-column input {
    margin-right: 8px;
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
</style>
    <section class="content">
        <div class="container-fluid">
            <div class="notice-card">

                <div class="notice-card-header">
                    Notice Information
                </div>

                <div class="notice-card-body">
                    <form method="post" enctype="multipart/form-data" >
                        @csrf

                        <div class="form-group">
                            <label>Title *</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. School Event" required>
                        </div>

                        <div class="form-group">
                            <label>Notice Date *</label>
                            <input type="date" name="notice_date" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Publish Date *</label>
                            <input type="date" name="publish_date" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Message</label>
                            <textarea name="message" class="form-control" rows="5" placeholder="Write notice message..."></textarea>
                        </div>

                        <div class="form-group">
                            <label>Message To</label>
                            <div class="message-to-column">
                                <label><input type="checkbox" value="3" name="message_to[]"> Student</label>
                                <label><input type="checkbox" value="4" name="message_to[]"> Parent</label>
                                <label><input type="checkbox" value="2" name="message_to[]"> Teacher</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Event Image</label>
                            <input type="file" name="event_image" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Table Image</label>
                            <input type="file" name="table_image" class="form-control">
                        </div>

                        <div class="text-right mt-4">
                            <button type="submit" class="btn-submit">Submit</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>
</div>
@endsection
