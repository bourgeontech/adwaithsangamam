@extends('layouts.app')

@section('content')

<div class="td-contact-form-area pt-115 pb-115">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">

                {{-- Success Card --}}
                <div class="text-center mb-4">
                    <div style="width:80px; height:80px; background:#d4edda; border-radius:50%;
                                display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                        <span style="font-size:36px;">✅</span>
                    </div>
                    <h4 style="color:#155724; font-weight:700;">Registration Successful!</h4>
                    <p class="text-muted">Your registration has been completed successfully.</p>
                </div>

                {{-- Coordinator Prompt Card --}}
                <div style="border:2px solid #f0a500; border-radius:14px; padding:30px;
                            background:linear-gradient(135deg,#fffdf0,#fff8e1); box-shadow:0 4px 20px rgba(0,0,0,0.08);">

                    <h5 style="font-family:var(--td-ff-body); font-size:20px; font-weight:700; color:#333; text-align:center;">
                        🙏 Coordinator Invitation
                    </h5>

                    <hr style="border-color:#f0a500; opacity:0.4;">

                    <p style="font-family:var(--td-ff-body); font-size:16px; color:#444; line-height:1.8; text-align:center;">
                        As a <strong>Guruswami</strong>, you are eligible to serve as a
                        <strong>Coordinator</strong> for this event.
                    </p>

                    <p style="font-family:var(--td-ff-body); font-size:15px; color:#666; text-align:center; margin-top:8px;">
                        గురుస్వామిగా మీరు ఈ కార్యక్రమంలో <strong>కోఆర్డినేటర్</strong>గా సేవ చేయడానికి అర్హులు.
                    </p>

                    <p style="font-family:var(--td-ff-body); font-size:16px; font-weight:600;
                              text-align:center; margin-top:20px; color:#333;">
                        Are you interested in becoming a Coordinator?<br>
                        <span style="font-size:14px; font-weight:400; color:#777;">
                            మీరు కోఆర్డినేటర్ అవడానికి ఆసక్తిగా ఉన్నారా?
                        </span>
                    </p>

                    <form action="{{ route('devotees.coordinator.decision') }}" method="POST" class="mt-4">
                        @csrf
                        <div class="row g-3">
                            <div class="col-6">
                                <button type="submit" name="decision" value="yes"
                                        style="width:100%; padding:14px; background:#28a745; color:#fff;
                                               border:none; border-radius:10px; font-size:18px;
                                               font-weight:700; cursor:pointer; transition:all 0.2s;"
                                        onmouseover="this.style.background='#1e7e34'"
                                        onmouseout="this.style.background='#28a745'">
                                    👍 Yes / అవును
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="submit" name="decision" value="no"
                                        style="width:100%; padding:14px; background:#dc3545; color:#fff;
                                               border:none; border-radius:10px; font-size:18px;
                                               font-weight:700; cursor:pointer; transition:all 0.2s;"
                                        onmouseover="this.style.background='#bd2130'"
                                        onmouseout="this.style.background='#dc3545'">
                                    👎 No / కాదు
                                </button>
                            </div>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection