      @extends('layouts.app')
@section('content')


      <!-- td-feature-area-end -->

        <!-- td-about-area-start -->
      <div class="td-about-area pt-140 pb-110 bg-position" data-background="assets/img/bg-1.jpg">
    <div class="container">
        <div class="row align-items-center mb-30">
            <div class="col-xl-6 col-lg-9 wow fadeInLeft" data-wow-duration="1.5s" data-wow-delay="0.3s">
                <div class="td-about-3-thumb mr-60 mb-30">
                    <img class="w-100" src="assets/img/KOTINAMARCHANA.png" alt="">
                </div>
            </div>
            <div class="col-xl-6 col-lg-9 wow fadeInRight" data-wow-duration="1.5s" data-wow-delay="0.3s">
                <div class="td-about-3-content-wrap mb-15">
                    <div class="td-about-2-content">

                        <h2 class="td-section-title mb-15">
                            Koti Namarchana 
                            <span class="brown-color">(10:00 AM)</span>
                        </h2>

                        <p class="para para-2 mb-10">
                            A Symphony of Chants and Discipline — Witness and participate in a historic display of faith.
                        </p>

                        {{-- Event Date & Venue --}}
                        <div style="background:#fff8ec; border-left:4px solid #f6a623; border-radius:6px; padding:12px 16px; margin-bottom:16px;">
                            <p style="margin:0 0 6px; font-weight:700; font-size:15px; color:#b5540a;      font-family: var(--td-ff-poppins);">
                                📅 12 December 2026 &nbsp;|&nbsp; Saturday
                            </p>
                            <p style="margin:0; font-size:14px; color:#555;     font-family: var(--td-ff-poppins);">
                                📍 GMR CONVENTION GROUND 
NEAR ORR, PATANCHERU HYDERABAD 
                            </p>
                        </div>

                        {{-- Session --}}
                        <div style="display:flex; gap:10px; margin-bottom:18px; flex-wrap:wrap;">
                            <div style="flex:1; min-width:140px; background:#fff3f3; border:1px solid #f6a623; border-radius:8px; padding:10px 14px; text-align:center;">
                                <div style="font-size:11px; font-weight:700; color:#f6a623; letter-spacing:1px; margin-bottom:4px;     font-family: var(--td-ff-poppins);"></div>
                                <div style="font-size:14px; font-weight:700; color:#333;     font-family: var(--td-ff-poppins);">10:00 AM</div>
                                <div style="font-size:12px; color:#777; margin-top:4px;     font-family: var(--td-ff-poppins);">18,000+ Ayyappa Swamies</div>
                            </div>
                        </div>

                        {{-- Gallery note --}}
                        <div style="background:#f0fdf4;      font-family: var(--td-ff-poppins);border-left:4px solid #27ae60; border-radius:6px; padding:10px 14px; margin-bottom:18px; font-size:13px; color:#1a5c35;">
                            🏟️ Approx. <strong>15,000 Swamies and devotees</strong> can participate from the <strong>Gallery</strong> — making this a truly massive spiritual gathering.
                        </div>

                        {{-- Feature list --}}
                        <div class="td-pricing-2-feature mb-45">
                            <ul>
                                <li>
                                    <span>
                                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M20 10.1771V11.0051C19.9989 12.9459 19.3704 14.8344 18.2084 16.3888C17.0463 17.9432 15.413 19.0804 13.5518 19.6307C11.6907 20.1809 9.70153 20.1149 7.88102 19.4423C6.06051 18.7697 4.50619 17.5266 3.44986 15.8985C2.39354 14.2704 1.89181 12.3444 2.01951 10.4078C2.14721 8.47126 2.89749 6.62784 4.15845 5.15252C5.41942 3.67719 7.1235 2.649 9.01657 2.22128C10.9096 1.79357 12.8902 1.98925 14.663 2.77915M20 3.80515L11 12.8141L8.3 10.1141" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <span><strong>World Record Attempt :</strong> Largest synchronized Ayyappa mantra chanting.</span>
                                </li>
                                <li>
                                    <span>
                                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M20 10.1771V11.0051C19.9989 12.9459 19.3704 14.8344 18.2084 16.3888C17.0463 17.9432 15.413 19.0804 13.5518 19.6307C11.6907 20.1809 9.70153 20.1149 7.88102 19.4423C6.06051 18.7697 4.50619 17.5266 3.44986 15.8985C2.39354 14.2704 1.89181 12.3444 2.01951 10.4078C2.14721 8.47126 2.89749 6.62784 4.15845 5.15252C5.41942 3.67719 7.1235 2.649 9.01657 2.22128C10.9096 1.79357 12.8902 1.98925 14.663 2.77915M20 3.80515L11 12.8141L8.3 10.1141" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <span><strong>Mass Participation :</strong> 18,000+ Ayyappa Swamis performing synchronized Anganāţanam (Chakra Japam) across 2 sessions.</span>
                                </li>
                                <li>
                                    <span>
                                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M20 10.1771V11.0051C19.9989 12.9459 19.3704 14.8344 18.2084 16.3888C17.0463 17.9432 15.413 19.0804 13.5518 19.6307C11.6907 20.1809 9.70153 20.1149 7.88102 19.4423C6.06051 18.7697 4.50619 17.5266 3.44986 15.8985C2.39354 14.2704 1.89181 12.3444 2.01951 10.4078C2.14721 8.47126 2.89749 6.62784 4.15845 5.15252C5.41942 3.67719 7.1235 2.649 9.01657 2.22128C10.9096 1.79357 12.8902 1.98925 14.663 2.77915M20 3.80515L11 12.8141L8.3 10.1141" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <span><strong>Sacred Chants :</strong> 1.8 Crore Ayyappa Maha Mantra chantings in 18 Ragas.</span>
                                </li>
                               
                                <li>
                                    <span>
                                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M20 10.1771V11.0051C19.9989 12.9459 19.3704 14.8344 18.2084 16.3888C17.0463 17.9432 15.413 19.0804 13.5518 19.6307C11.6907 20.1809 9.70153 20.1149 7.88102 19.4423C6.06051 18.7697 4.50619 17.5266 3.44986 15.8985C2.39354 14.2704 1.89181 12.3444 2.01951 10.4078C2.14721 8.47126 2.89749 6.62784 4.15845 5.15252C5.41942 3.67719 7.1235 2.649 9.01657 2.22128C10.9096 1.79357 12.8902 1.98925 14.663 2.77915M20 3.80515L11 12.8141L8.3 10.1141" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                    <span><strong>Inaugural Grace :</strong> Proposed inauguration by Sri. Revanth Reddy Garu, Hon'ble CM of Telangana.</span>
                                </li>
                               
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
               <div class="row justify-content-center" style="padding: 60px 0 40px;">
    <div class="col-xxl-10 col-xl-10 col-lg-11">
        <div class="td-schedule-2-title-wrap text-center mb-20 wow fadeInUp" 
             data-wow-duration="1.5s" data-wow-delay="0.3s"
             style="background:#fff8ec; border-radius:12px; padding:50px 40px; border-top:4px solid #f6a623; box-shadow:0 4px 20px rgba(0,0,0,0.06);">

            {{-- Icon --}}
            <div style="font-size:42px; margin-bottom:16px;">🏆</div>

            {{-- Title --}}
            <h2 class="td-section-title mb-10">
                The World Record Attempt
                <br>
                <span class="brown-color">A Historic Milestone in Devotion</span>
            </h2>

            {{-- Divider --}}
            <div style="width:60px; height:3px; background:#f6a623; border-radius:2px; margin:16px auto;"></div>

            {{-- Description --}}
            <p class="td-section-text" style="max-width:680px; margin:0 auto; line-height:1.9; font-size:15px;">
                Adwaitha Sangamam is not just about world records — it is the <strong>Living Expression of Oneness</strong>. 
                Witness the largest synchronized Ayyappa Mantra chanting ever attempted, 
                where thousands of voices unite as one sacred sound across GMR Convention Ground Near ORR,Patancheru,Hyderabad.
            </p>

        </div>
    </div>
</div></div>

        <!-- td-about-area-end -->