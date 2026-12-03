@extends('devotees.layouts.app')

@section('content')

{{-- Plain overlay (no Bootstrap JS) shown once right after registration --}}
<style>
@keyframes rsFadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes rsPopIn  { from { opacity: 0; transform: scale(.9) translateY(10px); } to { opacity: 1; transform: scale(1) translateY(0); } }
</style>
<div id="registrationSuccessOverlay" style="
    position: fixed; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0,0,0,0.65); z-index: 9999;
    display: flex; align-items: center; justify-content: center;
    padding: 20px;
    animation: rsFadeIn .25s ease-out;
">
    <div style="
        background: #fff;
        border-radius: 16px;
        padding: 36px 28px 30px;
        max-width: 380px;
        width: 100%;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        animation: rsPopIn .3s ease-out;
    ">
        <div style="
            width: 72px; height: 72px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 6px 16px rgba(39,174,96,0.35);
        ">
            <span style="color: #fff; font-size: 34px; line-height: 1;">&#10003;</span>
        </div>
        <h4 style="font-weight: 700; color: #1a1a1a; margin-bottom: 8px;">Registration Successful!</h4>
        <p class="text-muted mb-4" style="font-size: 14.5px;">
            Thank you for registering. One last step — please upload your photo to generate your ID card.
        </p>
        <button type="button" id="registrationSuccessContinueBtn" class="btn w-100" style="
            background: #1a1a1a; color: #edd14b; font-weight: 600;
            border-radius: 8px; padding: 10px; border: none;
        ">Continue</button>
    </div>
</div>

<div class="col-md-9">
<div class="container pt-80 pb-80">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 text-center">

                <h4 class="mb-2">One Last Step</h4>
                <p class="text-muted mb-4">
                    Please upload your photo to continue, or skip this step for now.
                </p>

                {{-- Passport-size photo frame: shows the correct aspect ratio
                     (35mm x 45mm) and previews whatever the devotee picks
                     before they submit, so they can see how it will look. --}}
                <div id="photoFrame" style="
                    width: 175px;
                    height: 225px;
                    margin: 0 auto 20px;
                    border: 2px dashed #999;
                    border-radius: 6px;
                    background: #f8f9fa;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    overflow: hidden;
                    position: relative;
                ">
                    <span id="photoFramePlaceholder" class="text-muted" style="font-size:13px; padding:10px;">
                        ? Passport Size Photo<br>(3.5cm × 4.5cm)
                    </span>
                    <img id="photoFramePreview" src="" alt="" style="display:none; width:100%; height:100%; object-fit:cover;">
                </div>

                <form id="photoUploadForm" method="POST"
                      action="{{ route('devotees.storePhoto') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3 text-start">
                        <input type="file" name="photo" id="photoInput" class="form-control @error('photo') is-invalid @enderror"
                               accept="image/jpeg,image/png" required>
                        <small class="text-muted d-block mt-1">
                            Allowed: JPG, PNG — any size, it'll be cropped to fit the frame above.
                        </small>
                        @error('photo')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        Upload &amp; Continue
                    </button>
                </form>

                <form method="POST" action="{{ route('devotees.skipPhoto') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary w-100">
                        Skip for now
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
</div>

<script>
document.getElementById('registrationSuccessContinueBtn').addEventListener('click', function () {
    document.getElementById('registrationSuccessOverlay').style.display = 'none';
});

document.getElementById('photoInput').addEventListener('change', function () {
    const file = this.files[0];
    const preview     = document.getElementById('photoFramePreview');
    const placeholder = document.getElementById('photoFramePlaceholder');

    if (!file) {
        preview.style.display = 'none';
        placeholder.style.display = 'block';
        return;
    }

    // Only images
    if (!file.type.startsWith('image/')) {
        alert('Only image files are allowed');
        this.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = function (e) {
        preview.src = e.target.result;
        preview.style.display = 'block';
        placeholder.style.display = 'none';
    };
    reader.readAsDataURL(file);
});
</script>
@endsection
