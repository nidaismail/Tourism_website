<!DOCTYPE html>
<html class="no-js" lang="en">
  <!-- Bootstrap CSS -->
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

<!-- jQuery (required for Bootstrap JS) -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <x-head/>

  <body>
    
  <x-preloader/>

    <!-- Start Header Section -->
    <x-header/>
    <x-header_search/>
    <!-- End Header Section -->
    
    <!-- Start Hero Section -->
    <section class="cs_hero cs_style_1 cs_center cs_ripple_activate cs_primary_bg" data-src="assets/images/hero_bg2.jpg">
  <div id="contentArea">
    <div class="search-item">
      <div class="container text-center">
        <h3 class="cs_hero_subtitle cs_white_color cs_ternary_font cs_fs_25 cs_normal text-uppercase">
          Your Pathway to Global Wellness and Adventure
        </h3>
        <h1 class="cs_hero_title cs_white_color cs_fs_100 wow fadeInUp"
            data-wow-duration="0.4s" data-wow-delay="0.2s">
          Explore, Discover and <br>Thrive with Us
        </h1>

        @if(session('success'))
          <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @elseif(session('error'))
          <div class="alert alert-danger mt-3">{{ session('error') }}</div>
        @endif
      </div>
    </div>
  </div>
</section>

{{-- All Contact Submissions --}}
<!--<div style="background:darkgrey; padding:30px; border-radius:10px;-->
<!--            box-shadow:0 6px 12px rgba(0,0,0,0.1);-->
<!--            width:80%; max-width:1500px; margin:40px auto;">-->
<!--  <h2 style="color:#333; font-size:28px; font-weight:bold;-->
<!--             text-align:center; margin-bottom:20px;">-->
<!--    All Contact Submissions-->
<!--  </h2>-->
<!--  <div class="table-responsive">-->
<!--  <table style="width:100%; border-collapse:collapse;-->
<!--                font-family:Arial,sans-serif; font-size:18px; color:#333;">-->
<!--    <thead style="background:#000; color:#fff; text-transform:uppercase; font-size:16px;">-->
<!--      <tr>-->
<!--        <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">#</th>-->
<!--        <th style="padding:20px; border:1px solid #ddd;  color:white;">Name</th>-->
<!--        <th style="padding:20px; border:1px solid #ddd;  color:white;">Email</th>-->
<!--        <th style="padding:20px; border:1px solid #ddd;  color:white;">Subject</th>-->
<!--        <th style="padding:20px; border:1px solid #ddd;  color:white;">Message</th>-->
<!--        <th style="padding:20px; border:1px solid #ddd; color:white;">Created Date</th>-->
<!--        <th style="padding:20px; border:1px solid #ddd;  color:white;">Created Time</th>-->
<!--      </tr>-->
<!--    </thead>-->
<!--    <tbody>-->
<!--      @forelse($contacts as $i => $c)-->
<!--        <tr style="background:#ecf0f1;">-->
<!--          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $i+1 }}</td>-->
<!--          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $c->name }}</td>-->
<!--          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $c->email }}</td>-->
<!--          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $c->subject }}</td>-->
<!--          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $c->message }}</td>-->
<!--          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $c->created_at->format('d-m-Y') }}</td>-->
<!--          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $c->created_at->format('h:i A') }}</td>-->
<!--        </tr>-->
<!--      @empty-->
<!--        <tr>-->
<!--          <td colspan="7" style="padding:20px; border:1px solid #ddd; text-align:center; color:#777;">-->
<!--            No contact submissions found.-->
<!--          </td>-->
<!--        </tr>-->
<!--      @endforelse-->
<!--    </tbody>-->
<!--  </table>-->
<!--</div>-->
<!--</div>-->
<div style="background:darkgrey; padding:30px; border-radius:10px;
            box-shadow:0 6px 12px rgba(0,0,0,0.1);
            width:80%; max-width:1500px; margin:40px auto;">
 <h2 style="color: #2c3e50; font-size: 30px; font-weight: 600; text-align: center; margin-bottom: 25px;">
    Inquiry Submissions Overview
</h2>
  <div class="table-responsive">
  <table style="width:100%; border-collapse:collapse;
                font-family:Arial,sans-serif; font-size:18px; color:#333;">
    <thead style="background:#000; color:#fff; text-transform:uppercase; font-size:16px;">
      <tr>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">ID</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Full Name</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Email</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Phone</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Location</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Destination</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Purpose</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Start Date</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">End Date</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Travelers</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Traveler Type</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Accommodation</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Services</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Medical</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;" >Budget</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Comments</th>
                     <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Referral</th>
                        <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Social Media Platform</th>
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Social Media Link</th>
         
                <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Created Date</th>
                 <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white;">Created Time</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($inquiries as $inquiry)
         <tr style="background:#ecf0f1;">
                <td  style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $inquiry->id }}</td>
                <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $inquiry->full_name }}</td>
                <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $inquiry->email }}</td>
                <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $inquiry->phone }}</td>
                <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $inquiry->location }}</td>
                <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $inquiry->destination }}</td>
                        <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">
                  {{ is_array($inquiry->purpose) ? implode(', ', $inquiry->purpose) : implode(', ', json_decode($inquiry->purpose, true)) }}
                </td>
                              <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">
                    {{ \Carbon\Carbon::parse($inquiry->start_date)->format('d-m-Y') }}
                </td>
                <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">
                    {{ \Carbon\Carbon::parse($inquiry->end_date)->format('d-m-Y') }}
                </td>
                      @php
    $travelerTypes = json_decode($inquiry->traveler_type, true);
    $labels = [
        'adult' => 'Adult (18-50 Years)',
        'senior' => 'Senior (Over 50 Years)',
        'child' => 'Child (Under 18 Years)',
    ];
@endphp

<!-- Travelers count -->
<td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">
    {{ $inquiry->travelers }}
</td>

<!-- Traveler type breakdown -->
<td style="padding:20px; border:1px solid #ddd;">
    @if (is_array($travelerTypes))
        @foreach ($travelerTypes as $type => $count)
            @if ($count > 0)
                {{ $labels[$type] ?? ucfirst($type) }}: {{ $count }}<br>
            @endif
        @endforeach
    @else
        N/A
    @endif
</td>

                   @php
                    $text = $inquiry->accommodation;
                
                    // 1. Dot ko space me badalna
                    $text = str_replace('.', ' ', $text);
                
                    // 2. Start & end commas hata dena
                    $text = trim($text, ', ');
                @endphp
                
                <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">
                    {{ $text }}
                </td>
                
                              <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">
                  {{ is_array($inquiry->services) ? implode(', ', $inquiry->services) : implode(', ', json_decode($inquiry->services, true)) }}
                </td>
                <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $inquiry->medical }}</td>
                <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $inquiry->budget }}</td>
                <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $inquiry->comments }}</td>
                    <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $inquiry->referral }}</td>
                              <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $inquiry->social_platform }}</td>
                   <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $inquiry->social_handle }}</td>
         
          
               
                <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $inquiry->created_at->format('d-m-Y') }}</td>
          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{$inquiry->created_at->format('h:i A') }}</td>
            </tr>
            @endforeach
          </tbody>
  </table>
</div>
</div>
{{-- Plan Your Journey Details --}}
<!--<div style="background:darkgrey; padding:30px; border-radius:10px;-->
<!--            box-shadow:0 6px 12px rgba(0,0,0,0.1);-->
<!--            width:110%; max-width:1500px; margin:40px auto;">-->
<!--  <h2 style="color:#333; font-size:28px; font-weight:bold;-->
<!--             text-align:center; margin-bottom:20px;">-->
<!--    Plan Your Journey Details-->
<!--  </h2>-->
<!--  <div class="table-responsive">-->
<!--  <table style="width:100%; border-collapse:collapse;-->
<!--                font-family:Arial,sans-serif; font-size:18px; color:#333;">-->
<!--    <thead style="background:#000; color:#fff; text-transform:uppercase; font-size:16px;">-->
<!--      <tr>-->
<!--        <th style="padding:20px; border:1px solid #ddd;  width:70px; color:white; ">#</th>-->
<!--        <th style="padding:20px; border:1px solid #ddd;  color:white;">Phone</th>-->
<!--        <th style="padding:20px; border:1px solid #ddd;  color:white;">Destination</th>-->
<!--        <th style="padding:20px; border:1px solid #ddd;  color:white;">Guests</th>-->
<!--        <th style="padding:20px; border:1px solid #ddd;  color:white;">Created Date</th>-->
<!--        <th style="padding:20px; border:1px solid #ddd; color:white;">Created Time</th>-->
<!--        <th style="padding:20px; border:1px solid #ddd;  color:white;">Add Comment</th>-->
<!--        <th style="padding:20px; border:1px solid #ddd;  color:white;">View Comments</th>-->
<!--      </tr>-->
<!--    </thead>-->
<!--    <tbody>-->
<!--      @foreach($reservations as $i => $r)-->
<!--        <tr style="background:#ecf0f1;">-->
<!--          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $i+1 }}</td>-->
<!--          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $r->phone }}</td>-->
<!--          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $r->destination }}</td>-->
<!--          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $r->guest }}</td>-->
<!--          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $r->created_at->format('d-m-Y') }}</td>-->
<!--          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">{{ $r->created_at->format('h:i A') }}</td>-->
<!--          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">-->
<!--            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#feedbackModal{{ $r->id }}">-->
<!--              Add-->
<!--            </button>-->
<!--          </td>-->
<!--          <td style="padding:20px; border:1px solid #ddd; white-space:nowrap;">-->
<!--            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#viewModal{{ $r->id }}">-->
<!--              View-->
<!--            </button>-->
<!--          </td>-->
<!--        </tr>-->

<!--        {{-- View Comments Modal --}}-->
<!--<div class="modal fade" id="viewModal{{ $r->id }}" tabindex="-1" role="dialog" aria-labelledby="viewModalLabel{{ $r->id }}" aria-hidden="true">-->
<!--  <div class="modal-dialog modal-lg" role="document">-->
<!--    <div class="modal-content" style="border-radius:10px; overflow:hidden;">-->
<!--      <div class="modal-header" style="background:darkgrey; color:white;">-->
<!--        <h5 class="modal-title" id="viewModalLabel{{ $r->id }}">-->
<!--          Reservation #{{ $r->id }} Comments-->
<!--        </h5>-->
<!--        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">-->
<!--          <span aria-hidden="true">&times;</span>-->
<!--        </button>-->
<!--      </div>-->
<!--      <div class="modal-body" style="font-family:Arial,sans-serif; font-size:16px; color:#333;">-->
<!--        @forelse($r->notesFeedback as $fb)-->
<!--          <div class="card mb-3" style="border:1px solid #ddd; border-radius:5px;">-->
<!--            <div class="card-body" style="padding:15px;">-->
<!--              <p style="margin-bottom:5px;"><strong>Note:</strong> {{ $fb->note }}</p>-->
<!--              <p><strong>Feedback:</strong> {{ $fb->feedback }}</p>-->
<!--              <small class="text-muted">Submitted on {{ $fb->created_at->format('d-m-Y h:i A') }}</small>-->
<!--            </div>-->
<!--          </div>-->
<!--        @empty-->
<!--          <p style="text-align:center; color:#777;">No feedback available</p>-->
<!--        @endforelse-->
<!--      </div>-->
<!--      <div class="modal-footer" style="border-top:1px solid #ddd; padding:15px;">-->
<!--        <button type="button" class="btn btn-secondary px-4" data-dismiss="modal">Close</button>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</div>-->

<!--        {{-- Add Feedback Modal --}}-->
<!--        <div class="modal fade" id="feedbackModal{{ $r->id }}" tabindex="-1" role="dialog" aria-hidden="true">-->
<!--          <div class="modal-dialog"><div class="modal-content">-->
<!--            <div class="modal-header">-->
<!--              <h5 class="modal-title">Add Feedback for #{{ $r->id }}</h5>-->
<!--              <button type="button" class="close" data-dismiss="modal">&times;</button>-->
<!--            </div>-->
<!--            <div class="modal-body">-->
<!--              <form action="{{ route('save.notes.feedback') }}" method="POST">-->
<!--                @csrf-->
<!--                <input type="hidden" name="reservation_id" value="{{ $r->id }}">-->
<!--                <div class="form-group">-->
<!--                  <label>Note</label>-->
<!--                  <textarea name="note" class="form-control" rows="3" required></textarea>-->
<!--                </div>-->
<!--                <div class="form-group">-->
<!--                  <label>Feedback</label>-->
<!--                  <textarea name="feedback" class="form-control" rows="3" required></textarea>-->
<!--                </div>-->
<!--                <button class="btn btn-primary">Save</button>-->
<!--              </form>-->
<!--            </div>-->
<!--          </div></div>-->
<!--        </div>-->

<!--      @endforeach-->
<!--    </tbody>-->
<!--  </table>-->
<!--</div>-->
<!--</div>-->
    <!-- Start Blog Section -->
    <!--<section>-->
    <!--  <div class="container-fluid">-->
    <!--    <div class="cs_section_heading cs_style_1 text-center">-->
    <!--      <h3 class="cs_section_title_up cs_ternary_font cs_accent_color cs_normal cs_fs_24">News & Blogs</h3>-->
    <!--      <h2 class="cs_section_title cs_semibold cs_fs_56 mb-0 wow fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.2s">Last Minute Amazing Deals</h2>-->
    <!--    </div>-->
    <!--    <div class="cs_height_55 cs_height_lg_40"></div>-->
    <!--    <div class="row cs_gap_y_24">-->
    <!--      <div class="col-lg-6">-->
    <!--        <article class="cs_post cs_style_1">-->
    <!--          <a href="{{ route('blogdetails') }}" class="cs_post_thumb cs_zoom overflow-hidden position-relative">-->
    <!--            <img src="assets/images/post_1.jpeg" alt="Post Thumb" class="cs_zoom_in">-->
    <!--            <div class="cs_posted_by position-absolute">-->
    <!--              <span class="cs_accent_bg cs_white_color">27</span>-->
    <!--              <span class="cs_primary_bg cs_white_color">March 2024</span>-->
    <!--            </div>-->
    <!--          </a>-->
    <!--          <div class="cs_post_info">-->
    <!--            <div class="cs_post_info_in">-->
    <!--              <div class="cs_post_avatar">-->
    <!--                <div class="cs_avatar_thumb">-->
    <!--                  <img src="assets/images/avatar_1.png" alt="Avatar">-->
    <!--                </div>-->
    <!--                <div class="cs_avatar_info">By. <br>Admin</div>-->
    <!--              </div>-->
    <!--              <h2 class="cs_post_title cs_fs_24 cs_semibold"><a href="{{ route('blogdetails') }}">Useful VS Code Esions Front- End Develop</a></h2>-->
    <!--              <p class="cs_post_subtitle">Lorem ipsum dolor sit amet, atomorum ds sosidon ium est as Id vim rrem princi pes suas molesti interpretaris</p>-->
    <!--              <div class="cs_post_btns cs_gray_bg_1">-->
    <!--                <a href="#">-->
    <!--                  <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">-->
    <!--                    <mask id="mask01" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="20" height="20">-->
    <!--                    <rect width="20" height="20" fill="#D9D9D9"/></mask>-->
    <!--                    <g mask="url(#mask01)"><path d="M1.66675 18.3337V3.33366C1.66675 2.87533 1.83008 2.48283 2.15675 2.15616C2.48286 1.83005 2.87508 1.66699 3.33341 1.66699H16.6667C17.1251 1.66699 17.5176 1.83005 17.8442 2.15616C18.1704 2.48283 18.3334 2.87533 18.3334 3.33366V13.3337C18.3334 13.792 18.1704 14.1845 17.8442 14.5112C17.5176 14.8373 17.1251 15.0003 16.6667 15.0003H5.00008L1.66675 18.3337ZM3.33341 14.3128L4.31258 13.3337H16.6667V3.33366H3.33341V14.3128Z" fill="currentColor"/></g>-->
    <!--                  </svg> Comment(5)</a>-->
    <!--                <a href="{{ route('blogdetails') }}" class="cs_post_btn cs_primary_bg">-->
    <!--                  More<svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip02)"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.15616 4.59014L1.31712 0.0641602C1.24542 0.0224266 1.164 0.000298672 1.08104 0H1.07968C0.996674 0.000329659 0.915216 0.022469 0.843465 0.0641992C0.771208 0.105407 0.711218 0.165101 0.669653 0.237153C0.628087 0.309204 0.606443 0.391019 0.606942 0.474199V9.52607C0.606614 9.60931 0.628283 9.69115 0.669757 9.76332C0.711231 9.83548 0.771035 9.89541 0.843117 9.93703C0.915198 9.97864 0.996997 10.0005 1.08023 10.0003C1.16346 10.0002 1.24518 9.97801 1.3171 9.93611L9.15616 5.41012C9.22813 5.36857 9.2879 5.30881 9.32946 5.23684C9.37101 5.16487 9.39289 5.08323 9.39289 5.00013C9.39289 4.91702 9.37101 4.83538 9.32946 4.76341C9.2879 4.69145 9.22813 4.63168 9.15616 4.59014Z" fill="currentColor"/></g><defs><clipPath id="clip02"><rect width="10" height="10" fill="currentColor"/></clipPath></defs>-->
    <!--                  </svg>                      -->
    <!--                </a>-->
    <!--              </div>-->
    <!--            </div>-->
    <!--          </div>-->
    <!--        </article>-->
    <!--      </div>-->
    <!--      <div class="col-lg-6">-->
    <!--        <article class="cs_post cs_style_1">-->
    <!--          <a href="{{ route('blogdetails') }}" class="cs_post_thumb cs_zoom overflow-hidden position-relative">-->
    <!--            <img src="assets/images/post_2.jpeg" alt="Post Thumb" class="cs_zoom_in">-->
    <!--            <div class="cs_posted_by position-absolute">-->
    <!--              <span class="cs_accent_bg cs_white_color">27</span>-->
    <!--              <span class="cs_primary_bg cs_white_color">March 2024</span>-->
    <!--            </div>-->
    <!--          </a>-->
    <!--          <div class="cs_post_info">-->
    <!--            <div class="cs_post_info_in">-->
    <!--              <div class="cs_post_avatar">-->
    <!--                <div class="cs_avatar_thumb">-->
    <!--                  <img src="assets/images/avatar_2.png" alt="Avatar">-->
    <!--                </div>-->
    <!--                <div class="cs_avatar_info">By. <br>Admin</div>-->
    <!--              </div>-->
    <!--              <h2 class="cs_post_title cs_fs_24 cs_semibold"><a href="{{ route('blogdetails') }}">Designing Better Linke Website And Email</a></h2>-->
    <!--              <p class="cs_post_subtitle">Lorem ipsum dolor sit amet, atomorum ds sosidon ium est as Id vim rrem princi pes suas molesti interpretaris</p>-->
    <!--              <div class="cs_post_btns cs_gray_bg_1">-->
    <!--                <a href="#">-->
    <!--                  <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">-->
    <!--                    <mask id="mask0_346_344" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="20" height="20">-->
    <!--                    <rect width="20" height="20" fill="#D9D9D9"/></mask>-->
    <!--                    <g mask="url(#mask0_346_344)"><path d="M1.66675 18.3337V3.33366C1.66675 2.87533 1.83008 2.48283 2.15675 2.15616C2.48286 1.83005 2.87508 1.66699 3.33341 1.66699H16.6667C17.1251 1.66699 17.5176 1.83005 17.8442 2.15616C18.1704 2.48283 18.3334 2.87533 18.3334 3.33366V13.3337C18.3334 13.792 18.1704 14.1845 17.8442 14.5112C17.5176 14.8373 17.1251 15.0003 16.6667 15.0003H5.00008L1.66675 18.3337ZM3.33341 14.3128L4.31258 13.3337H16.6667V3.33366H3.33341V14.3128Z" fill="currentColor"/></g>-->
    <!--                  </svg> Comment(5)-->
    <!--                </a>-->
    <!--                <a href="{{ route('blogdetails') }}" class="cs_post_btn cs_primary_bg">-->
    <!--                  More<svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_346_351)"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.15616 4.59014L1.31712 0.0641602C1.24542 0.0224266 1.164 0.000298672 1.08104 0H1.07968C0.996674 0.000329659 0.915216 0.022469 0.843465 0.0641992C0.771208 0.105407 0.711218 0.165101 0.669653 0.237153C0.628087 0.309204 0.606443 0.391019 0.606942 0.474199V9.52607C0.606614 9.60931 0.628283 9.69115 0.669757 9.76332C0.711231 9.83548 0.771035 9.89541 0.843117 9.93703C0.915198 9.97864 0.996997 10.0005 1.08023 10.0003C1.16346 10.0002 1.24518 9.97801 1.3171 9.93611L9.15616 5.41012C9.22813 5.36857 9.2879 5.30881 9.32946 5.23684C9.37101 5.16487 9.39289 5.08323 9.39289 5.00013C9.39289 4.91702 9.37101 4.83538 9.32946 4.76341C9.2879 4.69145 9.22813 4.63168 9.15616 4.59014Z" fill="currentColor"/></g><defs><clipPath id="clip0_346_351"><rect width="10" height="10" fill="currentColor"/></clipPath></defs>-->
    <!--                  </svg>                      -->
    <!--                </a>-->
    <!--              </div>-->
    <!--            </div>-->
                
    <!--          </div>-->
    <!--        </article>-->
    <!--      </div>-->
    <!--    </div>-->
    <!--  </div>-->
    <!--  <div class="cs_height_140 cs_height_lg_80"></div>-->
</div>
</div>
    <!--</section>-->
    <!-- End Blog Section -->

    <!-- Start footer -->
    <x-footer/>
    <!-- End footer -->

    <!-- Script -->
    <x-script/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Search Input -->


<!-- Content Section -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function(){
  function performSearch() {
    var value = $('#searchBox').val().toLowerCase(),
        found = false;

    $('#contentArea .search-item').each(function(){
      var txt = $(this).text().toLowerCase(),
          match = txt.indexOf(value) > -1;
      $(this).toggle(match);
      if (match) found = true;
    });

    $('#noResultsMessage').toggle(!found);
  }

  // Live search on typing
  $('#searchBox').on('keyup input', performSearch);

  // Also trigger on button click
  $('#searchButton').on('click', performSearch);

  // Prevent form submission & allow Enter to search
  $('#searchForm').on('submit', function(e){
    e.preventDefault();
    performSearch();
  });
});
</script>

<!-- Add this message in your HTML to show when no results are found -->

  </body>
</html>