@extends('layout.layout')

@section('content')

      <!-- Start Hero Section -->
      <x-hero subTitle='' img='assets/images/destination_header_bg1.jpg' title='Contact Us' />
      <!-- End Hero Section -->

      <!-- Start Contact Section -->
      <section>
        <div class="cs_height_140 cs_height_lg_80"></div>
           <div id="contentArea">
        <div class="search-item">
        <div class="container">
          <div class="row cs_gap_y_40">
            <div class="col-lg-3 col-md-6">
              <div class="cs_iconbox cs_style_5 cs_gray_bg cs_radius_5 text-center">
                <div class="cs_iconbox_icon cs_accent_bg cs_white_color cs_center cs_radius_5"><i class="fa-solid fa-location-dot"></i></div>
                <h2 class="cs_iconbox_title cs_fs_24 cs_semibold">Office Address</h2>
                <p class="cs_iconbox_subtitle mb-0">Office # 06, 2nd Floor, City Plaza, Plot # 5D, F-10 Markaz<br> Islamabad, Pakistan </p>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="cs_iconbox cs_style_5 cs_gray_bg cs_radius_5 text-center">
                <div class="cs_iconbox_icon cs_accent_bg cs_white_color cs_center cs_radius_5"><i class="fa-solid fa-phone"></i></div>
                <h2 class="cs_iconbox_title cs_fs_24 cs_semibold">Phone Call</h2>
                <p class="cs_iconbox_subtitle mb-0">+92 (51) 8466100-2 </p><br><br>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="cs_iconbox cs_style_5 cs_gray_bg cs_radius_5 text-center">
                <div class="cs_iconbox_icon cs_accent_bg cs_white_color cs_center cs_radius_5"><i class="fa-solid fa-envelope"></i></div>
                <h2 class="cs_iconbox_title cs_fs_24 cs_semibold">E-Mail Us</h2>
                <p class="cs_iconbox_subtitle mb-0">info@yninternational.com.pk <br> hr@yninternational.com.pk</p>
                <br>
              </div>
            </div>
            <div class="col-lg-3 col-md-6">
              <div class="cs_iconbox cs_style_5 cs_gray_bg cs_radius_5 text-center">
                <div class="cs_iconbox_icon cs_accent_bg cs_white_color cs_center cs_radius_5"><i class="fa-solid fa-headset"></i></div>
                <h2 class="cs_iconbox_title cs_fs_24 cs_semibold">Supports</h2>
                <p class="cs_iconbox_subtitle mb-0">24/7 any time support team <br> ready for supports.</p><br>
              </div>
            </div>
          </div>
        </div>
        </div>
        </div>
        <div class="cs_height_140 cs_height_lg_80"></div>
      </section>
      <!-- End Contact Section -->

      <!-- Start Contact Form Section -->
      <section class="cs_gray_bg">
           <div id="contentArea">
        <div class="search-item">
        <div class="cs_height_135 cs_height_lg_75"></div>
        <div class="container">
          <div class="cs_section_heading cs_style_1 text-center">
            <h3 style="padding-bottom:15px" class="cs_section_title_up cs_ternary_font cs_accent_color cs_normal cs_fs_24">CONTACT US</h3>
            <!--<h2 class="cs_section_title cs_semibold cs_fs_56 mb-0">Contact Information</h2>-->
          </div>
         <!-- Display Success Message -->
         @if(session('success'))
          <div class="alert alert-success">
            {{ session('success') }}
          </div>
        @endif

        <form action="{{ route('contactus.submit') }}" method="POST" class="cs_contact_form row cs_gap_y_24">
          @csrf
          <div class="col-lg-6">
            <div class="cs_input_field">
              <input type="text" name="name" placeholder="Enter Your Name" class="cs_form_field cs_radius_5" value="{{ old('name') }}" required>
              <span><i class="fa-regular fa-user"></i></span>
              @error('name')
                <div class="text-danger">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="col-lg-6">
            <div class="cs_input_field">
              <input type="email" name="email" class="cs_form_field cs_radius_5 cs_white_bg" placeholder="Enter Your E-Mail" value="{{ old('email') }}" required>
              <span><i class="fa-regular fa-envelope"></i></span>
              @error('email')
                <div class="text-danger">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="col-lg-12">
            <div class="cs_input_field">
              <input type="text" name="subject" class="cs_form_field cs_radius_5 cs_white_bg" placeholder="Select Subject" value="{{ old('subject') }}" required>
              @error('subject')
                <div class="text-danger">{{ $message }}</div>
              @enderror
            </div>
          </div>
          <div class="col-lg-12">
            <textarea name="message" rows="5" class="cs_form_field cs_radius_5 cs_white_bg" placeholder="Write Message..." required>{{ old('message') }}</textarea>
            @error('message')
              <div class="text-danger">{{ $message }}</div>
            @enderror
          </div>
          <div class="col-lg-12 text-center">
            <button type="submit" class="cs_btn cs_style_1 cs_fs_18 cs_medium cs_radius_4">
              <i class="fa-regular fa-envelope"></i> Send Message
            </button>
          </div>
        </form>
      </div>
      <div class="cs_height_100 cs_height_lg_60"></div>
    </div>
  </div>
</section>
      <!-- End Contact Form Section -->

      <!-- Start Location Section -->
      <div class="cs_google_map">
         <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5178.111114080047!2d73.00779683917101!3d33.69539396958505!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x695c72a55086241f%3A0x26d023870bdbbc74!2sYN%20International%20Travel%20%26%20Tours%20(Pvt)%20Ltd.!5e1!3m2!1sen!2sus!4v1752652085541!5m2!1sen!2sus" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          <!--<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3319.426823735538!2d73.00889907473794!3d33.697902836359134!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38dfbe6b84358b23%3A0x5c9647d9189c04f5!2sCity%20Plaza!5e0!3m2!1sen!2s!4v1745822001258!5m2!1sen!2s" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>-->
        <!--<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d96652.27317354927!2d-74.33557928194516!3d40.79756494697628!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c3a82f1352d0dd%3A0x81d4f72c4435aab5!2sTroy+Meadows+Wetlands!5e0!3m2!1sen!2sbd!4v1563075599994!5m2!1sen!2sbd" allowfullscreen=""></iframe>-->
      </div>
      <!-- End Location Section -->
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
</script>    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  @endsection