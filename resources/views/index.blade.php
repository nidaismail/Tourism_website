<!DOCTYPE html>
<style>
    .popup {
      display: none;
      position: fixed;
      z-index: 9999;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.7);
    }
     .read-more-btn {
        display: inline-block;
        margin-top: 15px;
        padding: 10px 20px;
        background-color: #57c3ab; /* dark red */
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        transition: background-color 0.3s ease;
      }
    
      .read-more-btn:hover {
        background-color: #df874e;
                color: #fff;
      }
    .popup-content {
      position: relative;
      background-color: white;
      margin: 5% auto;
      padding: 20px;
      width: 100%;
      max-width: 600px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 0 15px rgba(0,0,0,0.5);
    }

    .popup-content img {
      max-width: 100%;
      height: auto;
      border-radius: 10px;
    }

    .close-btn {
      position: absolute;
      top: 10px;
      right: 15px;
      font-size: 28px;
      font-weight: bold;
      color: #333;
      cursor: pointer;
    }
    /* Overlay background */
/* Overlay background */
#imgOverlay {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.6);
  z-index: 9999;
  align-items: center;     
  justify-content: center;
}

.img-container {
  position: relative;
  max-width: 90%;
  max-height: 90%;
  background: none;
  border-radius: 6px;
  overflow: visible;   /* ✅ no scroll by default */
}

/* ✅ On small screens, allow scrolling inside popup */
@media (max-height: 600px), (max-width: 500px) {
  #imgOverlay {
    align-items: flex-start;   /* popup starts near top */
    overflow: auto;            /* enable scrolling */
  }

  .img-container {
    max-height: none;   /* let content grow */
    margin: 20px auto;  /* spacing from top/bottom */
    overflow: auto;     /* scroll inside flyer */
  }
}



.img-close {
  position: absolute;
  top: 4px;   /* exactly top */
  right: 4px; /* exactly right */
  background: #ff4d4d;
  color: #fff;
  border: none;
  padding: 6px 10px;
  cursor: pointer;
  z-index: 10000;
  font-size: 16px;
  line-height: 1;
  border-radius: 6px;
}

.img-container img {
  display: block;
  max-width: 100%;
  max-height: 100%;
  width: auto;
  height: auto;
  object-fit: contain;
}


/* Inner container for PDF */
#pdfOverlay .pdf-container {
  width: 60%;
  height: 60%;
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 0 20px rgba(0,0,0,0.4);
  position: relative;
  overflow: hidden;
}

/* Overlay */
.pdf-overlay {
  display: none;               /* hidden by default */
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.6);
  z-index: 9999;
  align-items: center;
  justify-content: center;
}

/* Modal box */
.pdf-box {
  width: 60%;
  height: 60%;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.4);
  position: relative;
  overflow: hidden;
  display: flex;
  flex-direction: column;
}

/* Close button */
.pdf-close {
  position: absolute;
  top: 10px;
  right: 10px;
  background: #ff4d4d;
  color: #fff;
  border: none;
  padding: 6px 10px;
  border-radius: 6px;
  cursor: pointer;
  z-index: 1;
}

/* Iframe fills the box */
.pdf-frame {
  width: 100%;
  height: 100%;
  border: none;
}

/* Mobile: 90% width, 85% height */
@media (max-width: 768px) {
  .pdf-box {
    width: 90%;
    height: 85%;
  }
}


  </style>
<!--  <script>-->
<!--window.onload = function() {-->
<!--  document.getElementById("myPopup").style.display = "block";-->
<!--};-->

<!--function closePopup() {-->
<!--  document.getElementById("myPopup").style.display = "none";-->
<!--}-->
<!--</script>-->
<!--
<!DOCTYPE html>
<html class="no-js" lang="en">
  
  <x-head/>

  <body>
    
  <x-preloader/>

    <!-- Start Header Section -->
    <x-header/>
    <x-header_search/>
    <!-- End Header Section -->
    <!--Start of Tawk.to Script-->
<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/6876206e749494190c4521da/1j06mtco1';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
<!--End of Tawk.to Script-->
    <!-- Start Hero Section -->
<section class="cs_hero cs_style_1 cs_center cs_ripple_activate cs_primary_bg" data-src="assets/images/hero_bg22.jpg">
  <div id="contentArea">
    <div class="search-item">
      <div class="container">
        <div class="cs_hero_text text-center">
          <!--<h3 class="cs_hero_subtitle cs_white_color cs_ternary_font cs_fs_25 cs_normal text-uppercase">Your Pathway to Global Wellness and Adventure</h3>-->
          <h1 class="cs_hero_title cs_white_color cs_fs_100 wow fadeInUp" data-wow-duration="0.4s" data-wow-delay="0.2s">Seamless Pathways to International Healthcare and Wellness </h1>
        </div>

        <!-- Displaying success or error messages from session -->
        @if(session('success'))
          <div class="alert alert-success text-center mt-3">{{ session('success') }}</div>
        @elseif(session('error'))
          <div class="alert alert-danger text-center mt-3">{{ session('error') }}</div>
        @endif

        <div class="cs_find_form_wrap" style="position: relative; z-index: 10;">
        <h2 class="text-center cs_fs_30 cs_bold mb-4" style="color:white; background: linear-gradient(to right, #ff7e5f, #feb47b); 
            -webkit-background-clip: text; background-clip: text; font-size: 30px; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2); 
            padding-bottom: 0px; border-bottom: 2px solid #feb47b;">
          Plan Your Journey
        </h2>
        <p class="cs_find_form d-flex align-items-end gap-3 p-4 rounded shadow-lg bg-white" 
                style="max-width: 1000px; margin: 0 auto; justify-content: space-between;" style="color:white; background: linear-gradient(to right, #ff7e5f, #feb47b); 
            -webkit-background-clip: text; background-clip: text; font-size: 20px; padding-bottom: 0px;" align="justify">Please take a moment to fill out the form with your travel details, preferences, and destination — and we’ll handle the rest! </p>
            
          <div align="center">
              <a href="{{ route('inquiry.form') }}" class="read-more-btn">Plan Now</a>
              
          </div>
          <!--<form action="{{ route('reservations.store') }}" method="POST" -->
          <!--      class="cs_find_form d-flex align-items-end gap-3 p-4 rounded shadow-lg bg-white" -->
          <!--      style="max-width: 1000px; margin: 0 auto; justify-content: space-between;">-->
          <!--  @csrf-->

            <!-- Phone Number -->
          <!--  <div class="d-flex flex-column" style="flex: 1; min-width: 220px;">-->
          <!--    <label class="form-label cs_fs_18 cs_normal mb-2">Enter Contact Number</label>-->
          <!--    <input -->
          <!--      type="text" -->
          <!--      name="phone"  -->
          <!--      class="form-control custom-phone-input" -->
          <!--      placeholder="923005678910" -->
          <!--      style="height: 50px; font-size: 14px;" -->
          <!--      value="{{ old('phone') }}" required-->
          <!--    >-->
          <!--    @if ($errors->has('phone'))-->
          <!--      <div class="text-danger mt-2">{{ $errors->first('phone') }}</div>-->
          <!--    @endif-->
          <!--  </div>-->

            <!-- Destination -->
          <!--  <div class="d-flex flex-column" style="flex: 1; min-width: 220px;">-->
          <!--    <label class="form-label cs_fs_18 cs_normal mb-2">Where to?</label>-->
          <!--    <select name="destination" class="form-select custom-guest-select" style="height: 50px; font-size: 16px;" required>-->
          <!--      <option value="">Select Destination</option>-->
          <!--      <option value="Turkey" {{ old('destination') == 'Turkey' ? 'selected' : '' }}>Turkey</option>-->
          <!--      <option value="Thailand" {{ old('destination') == 'Thailand' ? 'selected' : '' }}>Thailand</option>-->
          <!--      <option value="Germany/UK" {{ old('destination') == 'Germany/UK' ? 'selected' : '' }}>Germany</option>-->
          <!--      <option value="UAE/Saudi Arabia" {{ old('destination') == 'UAE/Saudi Arabia' ? 'selected' : '' }}>UAE</option>po-->
          <!--      <option value="USA/Canada" {{ old('destination') == 'USA/Canada' ? 'selected' : '' }}>Saudi Arabia</option>-->
          <!--      <option value="Turkey" {{ old('destination') == 'Turkey' ? 'selected' : '' }}>USA</option>-->
          <!--      <option value="Thailand" {{ old('destination') == 'Thailand' ? 'selected' : '' }}>Canada</option>-->
          <!--      <option value="Germany/UK" {{ old('destination') == 'Germany/UK' ? 'selected' : '' }}>Malaysia (Coming Soon)</option>-->
          <!--      <option value="UAE/Saudi Arabia" {{ old('destination') == 'UAE/Saudi Arabia' ? 'selected' : '' }}>Singapore (Coming Soon)</option>-->
                
          <!--    </select>-->
          <!--    @if ($errors->has('destination'))-->
          <!--      <div class="text-danger mt-2">{{ $errors->first('destination') }}</div>-->
          <!--    @endif-->
          <!--  </div>-->

            <!-- Guests -->
          <!--  <div class="d-flex flex-column" style="flex: 1; min-width: 220px;">-->
          <!--    <label class="form-label cs_fs_18 cs_normal mb-2">Number of Travelers</label>-->
          <!--    <select name="guest" class="form-select custom-guest-select" style="height: 50px; font-size: 16px;" required>-->
          <!--      <option value="">Please Select</option>-->
          <!--      @for($i = 1; $i <= 10; $i++)-->
          <!--        <option value="{{ $i }}" {{ old('guest') == $i ? 'selected' : '' }}>{{ $i }}</option>-->
          <!--      @endfor-->
          <!--    </select>-->
          <!--    @if ($errors->has('guest'))-->
          <!--      <div class="text-danger mt-2">{{ $errors->first('guest') }}</div>-->
          <!--    @endif-->
          <!--  </div>-->

          <!--  <div style="padding-top: 30px;">-->
          <!--    <button type="submit" class="btn btn-primary cs_find_btn cs_bold cs_primary_font">-->
          <!--      Submit-->
          <!--    </button>-->
          <!--  </div>-->
          <!--</form>-->
        </div>
      </div>
    </div>
    <div class="cs_hero_shape_2"></div>
    <div class="cs_hero_shape_3"></div>
  </div>
</section>


    <!-- End Hero Section -->
<div id="myPopup" class="popup">
  <div class="popup-content">
    <span class="close-btn" onclick="closePopup()">&times;</span>

    <a href="{{ route('faqs') }}">
      <img src="assets/images/popup.jpg" alt="Open FAQ Page" style="max-width: 100%; cursor: pointer;">
    </a>

    <!-- Read More Button -->
    <a href="{{ route('faqs') }}" class="read-more-btn">More Info</a>
  </div>
</div>
</div>
 <!-- Start medical Section -->
 <section class="cs_hero cs_style_3 cs_bg_filed" data-src="assets/images/hero_bg_3.jpeg">
      <div class="cs_hero_in">
        <div class="cs_hero_img">
          <img src="assets/images/hero_3.png" alt="Hero Thumb">
        </div>
        <div class="cs_hero_text">
          <h3 class="cs_hero_mini_title cs_fs_25 text-uppercase cs_normal cs_accent_color cs_ternary_font">YN International</h3>
          <h1 class="cs_hero_title cs_fs_65 cs_semibold text-uppercase wow fadeInLeft" data-wow-duration="0.8s" data-wow-delay="0.2s">Healing Across Horizons — Your Global Wellness Partner</h1>
          <!--<p class="cs_hero_desc cs_fs_18">Global Access to Expert Medical Care for Complex Conditions<br>We specialize in arranging treatments in the following areas:</p>-->
          <!--<a href="{{ route('about') }}" class="cs_btn cs_style_1 cs_fs_18 cs_medium">-->
          <!--  Read More-->
          <!--  <svg width="20" height="10" viewBox="0 0 20 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19.5866 5.69629H0.41235C0.184269 5.69629 0 5.46776 0 5.1849C0 4.90204 0.184269 4.67352 0.41235 4.67352H18.5906L16.0881 1.57004C15.927 1.37028 15.927 1.04587 16.0881 0.846109C16.2492 0.646349 16.5108 0.646349 16.6718 0.846109L19.8792 4.82374C19.9977 4.97076 20.0325 5.1897 19.9681 5.38147C19.9036 5.57164 19.7529 5.69629 19.5866 5.69629Z" fill="currentColor"/><path d="M16.3435 9.11986C16.2384 9.11986 16.1333 9.08012 16.0538 8.99935C15.8935 8.83909 15.8935 8.57884 16.0538 8.41858L19.2487 5.22371C19.4089 5.06345 19.6692 5.06345 19.8294 5.22371C19.9897 5.38396 19.9897 5.64422 19.8294 5.80448L16.6346 8.99935C16.5538 9.08012 16.4487 9.11986 16.3435 9.11986Z" fill="currentColor"/>-->
          <!--  </svg>                -->
          <!--</a>-->
        </div>
      </div>
      <div class="cs_wave_animation"></div>
    </section>


    <!-- Start About Section -->
    <section class="cs_about cs_style_1">
    <div id="contentArea">
    <div class="search-item">
      <div class="cs_height_140 cs_height_lg_80"></div>
      <div class="container">
        <div class="row align-items-center cs_gap_y_40">
          <div class="col-lg-5"><img src="assets/images/about_img1.jpg" alt=""></div>
          <div class="col-lg-6 offset-lg-1">
            <div class="cs_section_heading cs_style_1">
              <h3 class="cs_section_title_up cs_ternary_font cs_accent_color cs_normal cs_fs_24">About YN International Travel & Tours</h3>
              <h2 class="cs_section_title cs_semibold cs_fs_56 mb-0 wow fadeInRight" data-wow-duration="0.8s" data-wow-delay="0.2s">Empowering Global Journeys, Enhancing Lives </h2>
            </div>
            <div class="cs_about_text">
              <p align="justify">YN International Travel & Tours, a proud subsidiary of GAK Healthcare International Limited, is Pakistan’s first specialized outbound medical tourism company. We connect patients to world-class hospitals and wellness centers through exclusive global partnerships. Our services cover everything from medical consultations and treatments to recovery support and luxury travel experiences.<br> In addition to medical tourism, we provide a full spectrum of travel services including visa consultancy, customized holiday plans, and student travel services, ensuring a seamless experience for individuals, families, and corporate clients.</p>
              <p align="justify" class="mb-0 cs_accent_color cs_medium cs_fs_18">Your Gateway to Global Journeys – From Spiritual Travels to Medical Excellence</p>
            </div>
            <ul class="cs_list cs_style_1 cs_mp0 cs_fs_18">
              <li align="justify">
                <i class="fa-solid fa-circle-check cs_accent_color"></i>
                Executive Health Checkups & Wellness Programs in Turkey, Malaysia, Thailand, and Uzbekistan
              </li>
              <li>
                <i class="fa-solid fa-circle-check cs_accent_color"></i>
                Customized Travel Packages for Students and Adventure Lovers
              </li>
              <li align="justify">
                <i class="fa-solid fa-circle-check cs_accent_color"></i>
                Affordable and Premium Umrah and Hajj Packages with Complete Guidance
              </li>
              </ul>
            <!--<a href="{{ route('about') }}" class="cs_btn cs_style_1 cs_fs_18 cs_medium">-->
            <!--  Read More-->
            <!--  <svg width="20" height="10" viewBox="0 0 20 10" fill="none" xmlns="http://www.w3.org/2000/svg">-->
            <!--    <path d="M19.5866 5.69629H0.41235C0.184269 5.69629 0 5.46776 0 5.1849C0 4.90204 0.184269 4.67352 0.41235 4.67352H18.5906L16.0881 1.57004C15.927 1.37028 15.927 1.04587 16.0881 0.846109C16.2492 0.646349 16.5108 0.646349 16.6718 0.846109L19.8792 4.82374C19.9977 4.97076 20.0325 5.1897 19.9681 5.38147C19.9036 5.57164 19.7529 5.69629 19.5866 5.69629Z" fill="currentColor"/>-->
            <!--    <path d="M16.3435 9.11986C16.2384 9.11986 16.1333 9.08012 16.0538 8.99935C15.8935 8.83909 15.8935 8.57884 16.0538 8.41858L19.2487 5.22371C19.4089 5.06345 19.6692 5.06345 19.8294 5.22371C19.9897 5.38396 19.9897 5.64422 19.8294 5.80448L16.6346 8.99935C16.5538 9.08012 16.4487 9.11986 16.3435 9.11986Z" fill="currentColor"/>-->
            <!--  </svg>                -->
            <!--</a>-->
          </div>
        </div>
      </div>
      <div class="cs_height_140 cs_height_lg_80"></div>
      </div>
      </div>
    </section>
    <!-- End About Section -->

    <!-- Start featured section -->
    <section class="cs_featured cs_style_1 cs_bg_filed" data-src="assets/images/feature_bg1.jpg">
    <div id="contentArea">
    <div class="search-item">
      <div class="cs_height_140 cs_height_lg_80"></div>
      <div class="container">
        <div class="row cs_gap_y_40 wow fadeIn" data-wow-duration="0.8s" data-wow-delay="0.2s">
          <div class="col-lg-3 col-sm-6">
            <div class="cs_iconbox cs_style_1">
              <div class="cs_iconbox_icon cs_radius_15 cs_center">
                <img src="assets/images/icons/feature_icon_1.svg" alt="Featured Icon">
              </div>
              <h2 class="cs_iconbox_title cs_fs_20 cs_semibold">Your Happiness First</h2>
              <p class="cs_iconbox_subtitle mb-0">We prioritize your comfort and satisfaction with smooth bookings and responsive support. </p>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6">
            <div class="cs_iconbox cs_style_1">
              <div class="cs_iconbox_icon cs_radius_15 cs_center">
                <img src="assets/images/icons/feature_icon_2.svg" alt="Featured Icon">
              </div>
              <h2 class="cs_iconbox_title cs_fs_20 cs_semibold">Travel with Confidence</h2>
              <p class="cs_iconbox_subtitle mb-0">From student trips to spiritual journeys, our plans ensure safety and excitement.</p>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6">
            <div class="cs_iconbox cs_style_1">
              <div class="cs_iconbox_icon cs_radius_15 cs_center">
                <img src="assets/images/icons/feature_icon_3.svg" alt="Featured Icon">
              </div>
              <h2 class="cs_iconbox_title cs_fs_20 cs_semibold">Expert Guides</h2>
              <p class="cs_iconbox_subtitle mb-0">Knowledgeable guides enrich your journey with local expertise and personal care.</p>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6">
            <div class="cs_iconbox cs_style_1">
              <div class="cs_iconbox_icon cs_radius_15 cs_center">
                <img src="assets/images/icons/feature_icon_4.svg" alt="Featured Icon">
              </div>
              <h2 class="cs_iconbox_title cs_fs_20 cs_semibold">Flexible Plans</h2>
              <p class="cs_iconbox_subtitle mb-0">Enjoy customizable dates and itineraries tailored to your lifestyle and needs.</p>
            </div>
          </div>
        </div>
      </div>
      <div class="cs_height_133 cs_height_lg_80"></div>
    </div>
    </div>
    </section>
    <!-- End featured section -->
    <div id="noResultsMessage" style="display: none; text-align: center; font-size: 16px; color: #ff0000; padding: 20px; background-color: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px; margin-top: 20px;">
  <p>No results found</p>
</div>
    <!-- Start Package Section -->
    <section>
    <div id="contentArea">
    <div class="search-item">
      <div class="cs_height_135 cs_height_lg_75"></div>
      <div class="container">
        <div class="cs_section_heading cs_style_1 text-center">
          <h3 class="cs_section_title_up cs_ternary_font cs_accent_color cs_normal cs_fs_24">CHOOSE YOUR PACKAGE</h3>
          <h2 class="cs_section_title cs_semibold cs_fs_56 mb-0 wow fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.2s">Popular Tours Packages</h2>
        </div>
        <div class="cs_height_55 cs_height_lg_40"></div>
      </div>
      <div class="container-fluid">
        <div class="row cs_gap_y_24">
          <div class="col-lg-3 col-sm-6">
            <div class="cs_card cs_style_1 cs_bg_filed cs_radius_5 position-relative" data-src="assets/images/package_img_1.jpg">
              <div class="cs_card_overlay cs_radius_5 position-absolute w-100 h-100"></div>
              <div class="cs_card_content position-absolute">
                <div class="cs_card_meta cs_white_color">
                  <div>
                    <i class="fa-solid fa-location-dot"></i>
                    <span>Thailand</span>
                  </div>
                  <div>
                    <i class="fa-regular fa-clock"></i>
                    <span>05-Days</span>
                  </div>
                  <div>
                    <!--<i class="fa-solid fa-star"></i>-->
                    <!--<span> 5K+ Rating</span>-->
                  </div>
                </div>
                <!--<h2 class="cs_card_title cs_fs_24 cs_medium cs_white_color"><a href="">Aegean Adventure</a></h2>-->
                <div class="cs_card_action">
                 <a href="assets/images/Bali_popup.jpg" 
                    class="cs_btn cs_style_1 cs_fs_18 cs_medium" 
                    onclick="openImage(event, this.href)">
                    Details
                  </a>




                  <!--<span class="cs_card_price cs_fs_24 cs_medium cs_white_color mb-0">$370</span>-->
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6">
            <div class="cs_card cs_style_1 cs_bg_filed cs_radius_5 position-relative" data-src="assets/images/package_img_2.jpg">
              <div class="cs_card_overlay cs_radius_5 position-absolute w-100 h-100"></div>
              <div class="cs_card_content position-absolute">
                <div class="cs_card_meta cs_white_color">
                  <div>
                    <i class="fa-solid fa-location-dot"></i>
                    <span>Acibadem - Istambul (Turkey)</span>
                  </div>
                  <!--<div>-->
                  <!--  <i class="fa-regular fa-clock"></i>-->
                  <!--  <span>06 Days</span>-->
                  <!--</div>-->
                  <div>
                    <!--<i class="fa-solid fa-star"></i>-->
                    <!--<span> 4.5K+ Rating</span>-->
                  </div>
                </div>
                <!--<h2 class="cs_card_title cs_fs_24 cs_medium cs_white_color"><a href="">Aegean Adventure</a></h2>-->
                <div class="cs_card_action">
                  <a href="assets/images/turkey_popup.jpg" 
                    class="cs_btn cs_style_1 cs_fs_18 cs_medium" 
                    onclick="openImage(event, this.href)">
                    Details
                  </a>
                  <!--<span class="cs_card_price cs_fs_24 cs_medium cs_white_color mb-0">$380</span>-->
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6">
            <div class="cs_card cs_style_1 cs_bg_filed cs_radius_5 position-relative" data-src="assets/images/package_img_3.jpg">
              <div class="cs_card_overlay cs_radius_5 position-absolute w-100 h-100"></div>
              <div class="cs_card_content position-absolute">
                <div class="cs_card_meta cs_white_color">
                  <div>
                    <i class="fa-solid fa-location-dot"></i>
                    <span>Thailand</span>
                  </div>
                  <div>
                    <i class="fa-regular fa-clock"></i>
                    <span>07 Days</span>
                  </div>
                  <div>
                    <!--<i class="fa-solid fa-star"></i>-->
                    <!--<span> 4K+ Rating</span>-->
                  </div>
                </div>
                <!--<h2 class="cs_card_title cs_fs_24 cs_medium cs_white_color"><a href="">Aegean Adventure</a></h2>-->
                <div class="cs_card_action">
                  <a href="assets/images/thailand_popup.jpg" 
                    class="cs_btn cs_style_1 cs_fs_18 cs_medium" 
                    onclick="openImage(event, this.href)">
                    Details
                  </a>
                  <!--<span class="cs_card_price cs_fs_24 cs_medium cs_white_color mb-0">$390</span>-->
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-sm-6">
            <div class="cs_card cs_style_1 cs_bg_filed cs_radius_5 position-relative" data-src="assets/images/package-umrah.jpg">
              <div class="cs_card_overlay cs_radius_5 position-absolute w-100 h-100"></div>
              <div class="cs_card_content position-absolute">
                <div class="cs_card_meta cs_white_color">
                  <div>
                    <i class="fa-solid fa-location-dot"></i>
                    <span>Umrah Package</span>
                  </div>
                  <div>
                    <i class="fa-regular fa-clock"></i>
                    <span>15 Days</span>
                  </div>
                  <div>
                    <!--<i class="fa-solid fa-star"></i>-->
                    <!--<span> 5K+ Rating</span>-->
                  </div>
                </div>
                <!--<h2 class="cs_card_title cs_fs_24 cs_medium cs_white_color"><a href="">Aegean Adventure</a></h2>-->
                 <div class="cs_card_action">
                  <a href="assets/images/umrah.jpg" 
                    class="cs_btn cs_style_1 cs_fs_18 cs_medium" 
                    onclick="openImage(event, this.href)">
                    Details
                  </a>
                  <!--<span class="cs_card_price cs_fs_24 cs_medium cs_white_color mb-0">$390</span>-->
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    </div>
    </section>
    <!-- End Package Section -->

    <!-- Start FunFact Section -->
    <section>
    <div id="contentArea">
    <div class="search-item">
      <div class="cs_height_135 cs_height_lg_80"></div>
      <div class="container">
        <div class="row cs_gap_y_40">
          <div class="col-lg-6">
            <div class="cs_image_box cs_style_1">
              <img src="assets/images/travel_111.png" alt="FunFact">
              <div class="cs_image_box_shape" data-src="assets/images/funfact_shape.png"></div>
            </div>
          </div>
          <div class="col-lg-5 offset-lg-1">
            <div class="cs_section_heading cs_style_1">
              <h3 class="cs_section_title_up cs_ternary_font cs_accent_color cs_normal cs_fs_24">MEDICAL TOURISM</h3><br>
              <h2 class="cs_section_title cs_semibold cs_fs_56 mb-0">Heal Beyond Borders</h2>
              <p class="cs_section_subtitle"><b>Your Health. Your Destination. Your Journey.</b></p><br>
              <p align="justify">At YN International, we believe quality healthcare knows no borders. As Pakistan’s leading medical tourism specialist, we connect patients with top international hospitals, renowned
doctors, and advanced treatments across the globe — all with compassion, transparency, and care. Whether you&#39;re seeking affordable surgery, a trusted second opinion, or wellness recovery in a
serene setting, we make your healing journey seamless from start to finish.</p><br><br>
<a href="{{ route('medicaltourism') }}" class="cs_post_btn cs_fs_18 cs_medium cs_accent_color">
                  Read More
                  <svg width="12" height="10" viewBox="0 0 12 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0 5.71429L0 4.28571L9 4.28571L6 1.42857L6.75 0L12 5L6.75 10L6 8.57143L9 5.71429L0 5.71429Z" fill="currentColor"></path></svg>                    
                 </a>

            </div>
            <!--<div class="cs_height_55 cs_height_lg_40"></div>-->
            <!--<div class="row cs_gap_y_24 position-relative">-->
            <!--  <div class="cs_funfact_1_icon cs_accent_bg cs_center rounded-circle">-->
            <!--    <svg width="40" height="36" viewBox="0 0 40 36" fill="none" xmlns="http://www.w3.org/2000/svg">-->
            <!--      <path fill-rule="evenodd" clip-rule="evenodd" d="M35.522 18.002C35.522 19.629 36.858 20.9528 38.5 20.9528C39.328 20.9528 40 21.6186 40 22.439V27.7916C40 32.318 36.284 36 31.716 36H8.286C3.718 36 0 32.318 0 27.7916V22.439C0 21.6186 0.672 20.9528 1.5 20.9528C3.144 20.9528 4.48 19.629 4.48 18.002C4.48 16.4166 3.198 15.2236 1.5 15.2236C1.102 15.2236 0.722 15.067 0.44 14.7876C0.158 14.5082 0 14.1296 0 13.7373L0.00400019 8.21028C0.00400019 3.68402 3.72 0 8.288 0H31.712C36.28 0 39.998 3.68402 39.998 8.21028L40 13.5649C40 13.9573 39.842 14.3378 39.562 14.6152C39.28 14.8946 38.9 15.0512 38.5 15.0512C36.858 15.0512 35.522 16.375 35.522 18.002ZM24.504 19.296L26.862 17.021C27.272 16.6286 27.414 16.05 27.236 15.515C27.06 14.9798 26.6 14.5994 26.044 14.522L22.786 14.0504L21.328 11.1254C21.078 10.622 20.57 10.3089 20.004 10.3069H20C19.436 10.3069 18.928 10.6201 18.674 11.1234L17.216 14.0504L13.964 14.52C13.402 14.5994 12.942 14.9798 12.764 15.515C12.588 16.05 12.73 16.6286 13.138 17.021L15.496 19.296L14.94 22.5124C14.844 23.0672 15.07 23.6182 15.53 23.9492C15.79 24.1334 16.092 24.2286 16.398 24.2286C16.632 24.2286 16.868 24.171 17.084 24.0582L20 22.5402L22.91 24.0542C23.414 24.3216 24.012 24.28 24.47 23.9472C24.932 23.6182 25.158 23.0672 25.062 22.5124L24.504 19.296Z" fill="white"/>-->
            <!--    </svg>                  -->
            <!--  </div>-->
              <!--<div class="col-sm-6">-->
              <!--  <div class="cs_funfact cs_style_1 text-center">-->
              <!--    <h3 class="cs_funfact_title cs_fs_40 cs_semibold cs_accent_color"><span class="odometer" data-count-to="502"></span>+</h3>-->
              <!--    <p class="cs_funfact_subtitle mb-0 cs_fs_18">Holiday Package</p>-->
              <!--  </div>-->
              <!--</div>-->
              <!--<div class="col-sm-6">-->
              <!--  <div class="cs_funfact cs_style_1 text-center">-->
              <!--    <h3 class="cs_funfact_title cs_fs_40 cs_semibold cs_accent_color"><span class="odometer" data-count-to="100"></span>+</h3>-->
              <!--    <p class="cs_funfact_subtitle mb-0 cs_fs_18">Luxury Hotel</p>-->
              <!--  </div>-->
              <!--</div>-->
              <!--<div class="col-sm-6">-->
              <!--  <div class="cs_funfact cs_style_1 text-center">-->
              <!--    <h3 class="cs_funfact_title cs_fs_40 cs_semibold cs_accent_color"><span class="odometer" data-count-to="77"></span>k</h3>-->
              <!--    <p class="cs_funfact_subtitle mb-0 cs_fs_18">Premium Airlines</p>-->
              <!--  </div>-->
              <!--</div>-->
              <!--<div class="col-sm-6">-->
              <!--  <div class="cs_funfact cs_style_1 text-center">-->
              <!--    <h3 class="cs_funfact_title cs_fs_40 cs_semibold cs_accent_color"><span class="odometer" data-count-to="2"></span>k+</h3>-->
              <!--    <p class="cs_funfact_subtitle mb-0 cs_fs_18">Happy Customer</p>-->
              <!--  </div>-->
              <!--</div>-->
            <!--</div>-->
          </div>
        </div>
      </div>
    </div>
    </div>
    </section>
    <!-- End FunFact Section -->

    <!-- Start destination Section -->
     <section>
     <div id="contentArea">
     <div class="search-item">
      <div class="cs_height_135 cs_height_lg_80"></div>
      <div class="container">
        <div class="cs_section_heading cs_style_1 text-center">
          <h3 class="cs_section_title_up cs_ternary_font cs_accent_color cs_normal cs_fs_34">POPULAR DESTINATION</h3>
          <!--<h2 class="cs_section_title cs_semibold cs_fs_56 mb-0 wow fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.2s">Popular Destinations</h2>-->
        </div>
        <div class="cs_height_55 cs_height_lg_40"></div>
        <div class="cs_grid_1">
          <div class="cs_grid_item">
            <a href="{{ route('destinationdetails') }}" class="cs_card cs_style_2 cs_zoom position-relative cs_radius_8">
              <div class="cs_card_thumb w-100 h-100">
                <img src="assets/images/Popular_Destinations/popular_destination_11.jpg" alt="Card Image" class="w-100 h-100 cs_zoom_in">
              </div>
              <div class="cs_card_content position-absolute">
                <h2 class="cs_card_title cs_fs_35 cs_medium cs_white_color">Eiffel Tower</h2>
                <p class="cs_card_subtitle cs_fs_18 cs_medium cs_white_color mb-0">Paris</p>
              </div>
            </a>
          </div>
          <div class="cs_grid_item">
            <a href="{{ route('destinationdetails') }}" class="cs_card cs_style_2 cs_zoom position-relative cs_radius_8">
              <div class="cs_card_thumb w-100 h-100">
                <img src="assets/images/Popular_Destinations/popular_destination_22.jpg" alt="Card Image" class="w-100 h-100 cs_zoom_in">
              </div>
              <div class="cs_card_content position-absolute">
                <h2 class="cs_card_title cs_fs_35 cs_medium cs_white_color">
                  Hagia Sophia Grand Mosque </h2>
                <p class="cs_card_subtitle cs_fs_18 cs_medium cs_white_color mb-0">
                 Turkey</p>
              </div>
            </a>
          </div>
          <div class="cs_grid_item">
            <a href="{{ route('destinationdetails') }}" class="cs_card cs_style_2 cs_zoom position-relative cs_radius_8">
              <div class="cs_card_thumb w-100 h-100">
                <img src="assets/images/Popular_Destinations/popular_destination_33.jpg" alt="Card Image" class="w-100 h-100 cs_zoom_in">
              </div>
              <div class="cs_card_content position-absolute">
                <h2 class="cs_card_title cs_fs_35 cs_medium cs_white_color">Phuket</h2>
                <p class="cs_card_subtitle cs_fs_18 cs_medium cs_white_color mb-0">Thailand</p>
              </div>
            </a>
          </div>
          <div class="cs_grid_item">
            <a href="{{ route('destinationdetails') }}" class="cs_card cs_style_2 cs_zoom position-relative cs_radius_8">
              <div class="cs_card_thumb w-100 h-100">
                <img src="assets/images/popular_destination_41.png" alt="Card Image" class="w-100 h-100 cs_zoom_in">
              </div>
              <div class="cs_card_content position-absolute">
                <h2 class="cs_card_title cs_fs_35 cs_medium cs_white_color">Stonehenge, Wiltshire</h2>
                <p class="cs_card_subtitle cs_fs_18 cs_medium cs_white_color mb-0">UK</p>
              </div>
            </a>
          </div>
          <div class="cs_grid_item">
            <a href="{{ route('destinationdetails') }}" class="cs_card cs_style_2 cs_zoom position-relative cs_radius_8">
              <div class="cs_card_thumb w-100 h-100">
                <img src="assets/images/popular_destination_51.png" alt="Card Image" class="w-100 h-100 cs_zoom_in">
              </div>
              <div class="cs_card_content position-absolute">
                <h2 class="cs_card_title cs_fs_35 cs_medium cs_white_color">Gardens By The Bay</h2>
                <p class="cs_card_subtitle cs_fs_18 cs_medium cs_white_color mb-0">Singapore</p>
              </div>
            </a>
          </div>
        </div>
      </div>
      <div class="cs_height_140 cs_height_lg_80"></div>
      </div>
      </div>
    </section>
    <!-- End destination Section -->

    <!-- Start Banner Section -->
    <section class="cs_banner cs_style_1 cs_bg_filed cs_primary_bg" data-src="assets/images/banner_bg.jpg">
    <div id="contentArea">
    <div class="search-item">
      <div class="cs_height_125 cs_height_lg_70"></div>
      <div class="container">
        <div class="cs_banner_text cs_white_color">
          <h2 class="cs_banner_title cs_white_color cs_fs_56 wow fadeInRight" data-wow-duration="0.8s" data-wow-delay="0.2s">A Wonderful Experience</h2>
          <p class="cs_banner_subtitle cs_fs_18">Great for anyone wanting a break and a smooth travel plan. I felt relaxed and well taken care of
the whole time.<br>
YN Intl Travel &amp; Tours handled everything perfectly, from flights to activities. I didn’t have to
worry about a thing!</p>
          <!--<div class="cs_banner_review cs_medium">-->
          <!--  <svg width="110" height="22" viewBox="0 0 110 22" fill="none" xmlns="http://www.w3.org/2000/svg">-->
          <!--    <path d="M0 0H20.7736V21.309H0V0Z" fill="#1BB580"/>-->
          <!--    <path d="M22.1582 0H42.9318V21.309H22.1582V0Z" fill="#1BB580"/>-->
          <!--    <path d="M44.3164 0H65.09V21.309H44.3164V0Z" fill="#1BB580"/>-->
          <!--    <path d="M66.4746 0H87.2482V21.309H66.4746V0Z" fill="#1BB580"/>-->
          <!--    <path d="M88.6328 0H109.406V21.309H88.6328V0Z" fill="#1BB580"/>-->
          <!--    <path d="M10.5865 13.8223L13.0471 13.1743L14.0752 16.4669L10.5865 13.8223ZM16.2493 9.56647H11.918L10.5865 5.32812L9.25513 9.56647H4.92383L8.42932 12.1935L7.09791 16.4319L10.6034 13.8048L12.7606 12.1935L16.2493 9.56647Z" fill="white"/>-->
          <!--    <path d="M32.7447 13.8223L35.2053 13.1743L36.2334 16.4669L32.7447 13.8223ZM38.4075 9.56647H34.0762L32.7447 5.32812L31.4133 9.56647H27.082L30.5875 12.1935L29.2561 16.4319L32.7616 13.8048L34.9188 12.1935L38.4075 9.56647Z" fill="white"/>-->
          <!--    <path d="M54.9049 13.8223L57.3655 13.1743L58.3935 16.4669L54.9049 13.8223ZM60.5676 9.56647H56.2363L54.9049 5.32812L53.5735 9.56647H49.2422L52.7477 12.1935L51.4163 16.4319L54.9218 13.8048L57.079 12.1935L60.5676 9.56647Z" fill="white"/>-->
          <!--    <path d="M77.0631 13.8223L79.5237 13.1743L80.5517 16.4669L77.0631 13.8223ZM82.7258 9.56647H78.3945L77.0631 5.32812L75.7317 9.56647H71.4004L74.9059 12.1935L73.5745 16.4319L77.08 13.8048L79.2372 12.1935L82.7258 9.56647Z" fill="white"/>-->
          <!--    <path d="M99.2213 13.8223L101.682 13.1743L102.71 16.4669L99.2213 13.8223ZM104.884 9.56647H100.553L99.2213 5.32812L97.8899 9.56647H93.5586L97.0641 12.1935L95.7327 16.4319L99.2382 13.8048L101.395 12.1935L104.884 9.56647Z" fill="white"/>-->
          <!--  </svg>   -->
          <!--  01 Jan 2024           -->
          <!--</div>-->
        </div>
      </div>
      <div class="cs_height_140 cs_height_lg_80"></div>
    </div>
    </div>
    </section>
    <!-- End Banner Section -->

    <!-- Start Steps Section -->
    <section>
    <div id="contentArea">
    <div class="search-item">
      <div class="cs_height_135 cs_height_lg_80"></div>
      <div class="container">
        <div class="cs_section_heading cs_style_1 text-center">
          <h3 class="cs_section_title_up cs_ternary_font cs_accent_color cs_normal cs_fs_24">HOW IT WORKS</h3>
          <h2 class="cs_section_title cs_semibold cs_fs_56 mb-0 wow fadeInUp" data-wow-duration="0.8s" data-wow-delay="0.2s">Getting Started? It’s Simple</h2>
        </div>
        <div class="cs_height_55 cs_height_lg_40"></div>
        <div class="cs_steps cs_style_1">
          <div class="cs_step text-center position-relative">
            <div class="cs_step_thumb rounded-circle position-relative">
              <img src="assets/images/working_process_1.png" alt="Thumb" class="rounded-circle">
              <span class="cs_step_number cs_semibold text-white cs_fs_25 rounded-circle cs_accent_bg d-flex align-items-center justify-content-center position-absolute">01</span>
            </div>
            <h2 class="cs_fs_25 cs_semibold">Submit Your Travel Request</h2>
            <p class="m-0">Tell us where you want to go and what you need, whether it’s a leisure trip, medical tour, or group travel. We’ll take it from there.</p>
          </div>
          <div class="cs_step text-center position-relative">
            <div class="cs_step_thumb rounded-circle position-relative">
              <img src="assets/images/working_process_2.png" alt="Thumb" class="rounded-circle">
              <span class="cs_step_number cs_semibold text-white cs_fs_25 rounded-circle cs_accent_bg d-flex align-items-center justify-content-center position-absolute">02</span>
            </div>
            <h2 class="cs_fs_25 cs_semibold">Customize &amp; Confirm</h2>
            <p class="m-0">Choose from a tailored package that includes flights, hotels, activities, and visa assistance. Adjust it to your preferences and confirm with ease.</p>
          </div>
          <div class="cs_step text-center position-relative">
            <div class="cs_step_thumb rounded-circle position-relative">
              <img src="assets/images/working_process_3.png" alt="Thumb" class="rounded-circle">
              <span class="cs_step_number cs_semibold text-white cs_fs_25 rounded-circle cs_accent_bg d-flex align-items-center justify-content-center position-absolute">03</span>
            </div>
            <h2 class="cs_fs_25 cs_semibold">Travel Hassle-Free</h2>
            <p class="m-0">Relax while we handle the rest, from airport pickups to guided tours. Your journey will be smooth, supported, and unforgettable.</p>
          </div>
        </div>
      </div>
      <div class="cs_height_133 cs_height_lg_80"></div>
    </div>
    </div>
    </section>
    <!-- End Steps Section -->
<!-- <section class="cs_banner cs_style_1 cs_bg_filed cs_primary_bg" data-src="assets/images/Umrah_111.jpg">-->
<!--    <div id="contentArea">-->
<!--    <div class="search-item">-->
<!--      <div class="cs_height_125 cs_height_lg_70"></div>-->
<!--      <div class="container">-->
<!--        <div class="cs_banner_text cs_white_color">-->
<!--          <h4 class="cs_banner_title cs_black_color cs_fs_56 wow fadeInRight" data-wow-duration="0.8s" data-wow-delay="0.2s">Umrah Packages </h4>-->
<!--          <p style="color:black" align:'justify' class="cs_banner_subtitle cs_fs_18"><b>21-Day Umrah Journey from Islamabad</b><br>Join YN International Travel & Tours for our Premium 21-Day Umrah Package (1447-H) with direct flights via Saudia Airlines from Islamabad.<br>-->
<!--            <br><b>2 Customizable Packages Available</b> </p>-->
<!--          <p style="color:black; padding-left:30px;" class="cs_banner_subtitle cs_fs_18"> Comfortable Hotels in Makkah & Madina <br> Shuttle Services Included <br> Departure: 28th July | Return: 17th August</p>-->
<!--<p style="color:black;" class="cs_banner_subtitle cs_fs_20"><b><i>Book now and experience peace, devotion, and unforgettable moments in the holiest cities.</i></b></p>-->
          <!--<div class="cs_banner_review cs_medium">-->
          <!--  <svg width="110" height="22" viewBox="0 0 110 22" fill="none" xmlns="http://www.w3.org/2000/svg">-->
          <!--    <path d="M0 0H20.7736V21.309H0V0Z" fill="#1BB580"/>-->
          <!--    <path d="M22.1582 0H42.9318V21.309H22.1582V0Z" fill="#1BB580"/>-->
          <!--    <path d="M44.3164 0H65.09V21.309H44.3164V0Z" fill="#1BB580"/>-->
          <!--    <path d="M66.4746 0H87.2482V21.309H66.4746V0Z" fill="#1BB580"/>-->
          <!--    <path d="M88.6328 0H109.406V21.309H88.6328V0Z" fill="#1BB580"/>-->
          <!--    <path d="M10.5865 13.8223L13.0471 13.1743L14.0752 16.4669L10.5865 13.8223ZM16.2493 9.56647H11.918L10.5865 5.32812L9.25513 9.56647H4.92383L8.42932 12.1935L7.09791 16.4319L10.6034 13.8048L12.7606 12.1935L16.2493 9.56647Z" fill="white"/>-->
          <!--    <path d="M32.7447 13.8223L35.2053 13.1743L36.2334 16.4669L32.7447 13.8223ZM38.4075 9.56647H34.0762L32.7447 5.32812L31.4133 9.56647H27.082L30.5875 12.1935L29.2561 16.4319L32.7616 13.8048L34.9188 12.1935L38.4075 9.56647Z" fill="white"/>-->
          <!--    <path d="M54.9049 13.8223L57.3655 13.1743L58.3935 16.4669L54.9049 13.8223ZM60.5676 9.56647H56.2363L54.9049 5.32812L53.5735 9.56647H49.2422L52.7477 12.1935L51.4163 16.4319L54.9218 13.8048L57.079 12.1935L60.5676 9.56647Z" fill="white"/>-->
          <!--    <path d="M77.0631 13.8223L79.5237 13.1743L80.5517 16.4669L77.0631 13.8223ZM82.7258 9.56647H78.3945L77.0631 5.32812L75.7317 9.56647H71.4004L74.9059 12.1935L73.5745 16.4319L77.08 13.8048L79.2372 12.1935L82.7258 9.56647Z" fill="white"/>-->
          <!--    <path d="M99.2213 13.8223L101.682 13.1743L102.71 16.4669L99.2213 13.8223ZM104.884 9.56647H100.553L99.2213 5.32812L97.8899 9.56647H93.5586L97.0641 12.1935L95.7327 16.4319L99.2382 13.8048L101.395 12.1935L104.884 9.56647Z" fill="white"/>-->
          <!--  </svg>   -->
          <!--  01 Jan 2024           -->
          <!--</div>-->
<!--        </div>-->
<!--      </div>-->
<!--      <div class="cs_height_140 cs_height_lg_80"></div>-->
<!--    </div>-->
<!--    </div>-->
<!--    </section>-->
    <!-- Start Video Section -->
    <section>
    <div style="padding-top:60px" id="contentArea">
    <div class="search-item">
      <div class="container">
        <div class="cs_video_block cs_style_1 cs_bg_filed position-relative" data-src="assets/images/video_block1.jpeg">
          <a href="https://www.youtube.com/embed/7khoMaG4JfU?si=FwZN8RATxYpfDq6O" class="cs_player_btn cs_center cs_accent_bg cs_video_open">
            <svg width="40" height="47" viewBox="0 0 40 47" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M36.9921 17.8114L9.63992 0.951019C7.66105 -0.267256 5.26855 -0.317908 3.23984 0.815524C1.21113 1.94878 0 4.01294 0 6.3367V39.9039C0 43.4175 2.83109 46.2914 6.31071 46.3104C6.32021 46.3104 6.32971 46.3105 6.33902 46.3105C7.42642 46.3104 8.55958 45.9696 9.61794 45.3238C10.4693 44.8043 10.7384 43.693 10.219 42.8417C9.69952 41.9902 8.58807 41.7212 7.73693 42.2407C7.2419 42.5426 6.75844 42.6988 6.33016 42.6987C5.01727 42.6916 3.61159 41.5669 3.61159 39.904V6.33679C3.61159 5.33994 4.13113 4.4547 5.00127 3.96853C5.87149 3.48236 6.89764 3.50407 7.74543 4.02606L35.0977 20.8864C35.9198 21.3926 36.3902 22.2366 36.3882 23.2021C36.3862 24.1674 35.9124 25.0095 35.0857 25.514L15.31 37.6224C14.4594 38.1432 14.192 39.2549 14.7128 40.1054C15.2335 40.956 16.3453 41.2234 17.1959 40.7026L36.9693 28.5956C38.8625 27.4407 39.9955 25.4272 40 23.2093C40.0045 20.9916 38.8797 18.9735 36.9921 17.8114Z" fill="currentColor" />
            </svg>
          </a>
          
          
          <!--<a href="https://www.youtube.com/embed/eSUmkFPln_U" class="cs_player_btn cs_center cs_accent_bg cs_video_open">-->
          <!--  <svg width="40" height="47" viewBox="0 0 40 47" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M36.9921 17.8114L9.63992 0.951019C7.66105 -0.267256 5.26855 -0.317908 3.23984 0.815524C1.21113 1.94878 0 4.01294 0 6.3367V39.9039C0 43.4175 2.83109 46.2914 6.31071 46.3104C6.32021 46.3104 6.32971 46.3105 6.33902 46.3105C7.42642 46.3104 8.55958 45.9696 9.61794 45.3238C10.4693 44.8043 10.7384 43.693 10.219 42.8417C9.69952 41.9902 8.58807 41.7212 7.73693 42.2407C7.2419 42.5426 6.75844 42.6988 6.33016 42.6987C5.01727 42.6916 3.61159 41.5669 3.61159 39.904V6.33679C3.61159 5.33994 4.13113 4.4547 5.00127 3.96853C5.87149 3.48236 6.89764 3.50407 7.74543 4.02606L35.0977 20.8864C35.9198 21.3926 36.3902 22.2366 36.3882 23.2021C36.3862 24.1674 35.9124 25.0095 35.0857 25.514L15.31 37.6224C14.4594 38.1432 14.192 39.2549 14.7128 40.1054C15.2335 40.956 16.3453 41.2234 17.1959 40.7026L36.9693 28.5956C38.8625 27.4407 39.9955 25.4272 40 23.2093C40.0045 20.9916 38.8797 18.9735 36.9921 17.8114Z" fill="currentColor" />-->
          <!--  </svg>-->
          <!--</a>-->
         <!--<h2 class="cs_video_title cs_fs_60 cs_semibold cs_white_color position-absolute mb-0">Your Journey Starts Here!</h2>-->
          <!--<span class="cs_location cs_fs_20 cs_white_color">-->
            <!--<i class="fa-solid fa-location-dot"></i> Office No. 6, 2nd Floor, City Plaza, F-10 Markaz, Islamabad.</span>-->
          <!--<span class="cs_location cs_fs_20 cs_white_color">-->
          <!--  <i class="fa-solid fa-location-dot"></i> Location Mountain Strait, Any State</span>-->
        </div>
      </div>
    </div>
    </div>
    </section>
    <!-- End Video Section -->

    <!-- Start Brands Section -->
    <div>
      <div class="cs_height_76 cs_height_lg_40"></div>
      <div id="contentArea">
    <div class="search-item">
      <!--<div class="container">-->
      <!--  <div class="cs_brand_list cs_style_1">-->
      <!--    <div class="cs_brand"><img src="assets/images/brand_1.svg" alt="Brand"></div>-->
      <!--    <div class="cs_brand"><img src="assets/images/brand_2.svg" alt="Brand"></div>-->
      <!--    <div class="cs_brand"><img src="assets/images/brand_3.svg" alt="Brand"></div>-->
      <!--    <div class="cs_brand"><img src="assets/images/brand_4.svg" alt="Brand"></div>-->
      <!--    <div class="cs_brand"><img src="assets/images/brand_5.svg" alt="Brand"></div>-->
      <!--  </div>-->
      <!--</div>-->
      <!--<div class="cs_height_135 cs_height_lg_80"></div>-->
    </div>
    <!-- End Brands Section -->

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

<!-- PDF Overlay -->
<!-- PDF Overlay -->
<div id="imgOverlay">
  <!-- Inner Container -->
  <div class="img-container">
    <!-- Close Button -->
    <button onclick="closeImage()" class="img-close">✖</button>
    <!-- Image -->
    <img id="imageFrame" src="" alt="Tour Details" />
  </div>
</div>

    <!-- Start footer -->
    <x-footer/>
    <!-- End footer -->
<!-- PDF Overlay -->
<!-- PDF Modal -->
<div id="pdfOverlay" class="pdf-overlay" aria-hidden="true">
  <div class="pdf-box" role="dialog" aria-modal="true" aria-label="PDF Viewer">
    <button type="button" class="pdf-close" aria-label="Close">✖</button>
    <!-- Using iframe so we can fall back to Google Docs Viewer on mobile if needed -->
    <iframe id="pdfFrame" class="pdf-frame"></iframe>
  </div>
</div>


    <!-- Script -->
    <x-script/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Search Input -->

<script>
 function openImage(event, imgUrl) {
  event.preventDefault(); // prevent normal link behavior
  document.getElementById("imageFrame").src = imgUrl;
  document.getElementById("imgOverlay").style.display = "flex";
}

function closeImage() {
  document.getElementById("imgOverlay").style.display = "none";
  document.getElementById("imageFrame").src = "";
}
  // Open PDF function
  function openPDF(pdfUrl) {
    document.getElementById("pdfFrame").src = pdfUrl;
    document.getElementById("pdfOverlay").style.display = "flex";
  }


(function () {
  const overlay   = document.getElementById('pdfOverlay');
  const frame     = document.getElementById('pdfFrame');
  const closeBtn  = overlay.querySelector('.pdf-close');

  // Mobile detection for PDF fallback
  const isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);

  // Normalize URL helper (removes trailing slash after .pdf)
  function normalizePdfUrl(url) {
    if (!url) return '';
    return url.replace(/\.pdf\/?$/i, '.pdf');
  }

  // Open modal with given PDF
  function openPDF(url) {
    const clean = normalizePdfUrl(url);

    // Use Google Docs Viewer on mobile to avoid blank embeds
    const src = isMobile
      ? 'https://docs.google.com/gview?embedded=true&url=' + encodeURIComponent(clean)
      : clean;

    frame.src = src;
    overlay.style.display = 'flex';
    document.body.style.overflow = 'hidden'; // lock scroll
  }

  // Close modal
  function closePDF() {
    overlay.style.display = 'none';
    frame.src = '';
    document.body.style.overflow = ''; // restore scroll
  }

  // Event delegation for all .pdf-link anchors
  document.addEventListener('click', function (e) {
    const link = e.target.closest('.pdf-link');
    if (!link) return;

    e.preventDefault();               // stop navigation
    const dataSrc = link.getAttribute('data-src');
    const hrefSrc = link.getAttribute('href');
    // Prefer data-src; fall back to href if provided
    openPDF(dataSrc || hrefSrc);
  });

  // Close interactions
  closeBtn.addEventListener('click', closePDF);
  overlay.addEventListener('click', function (e) {
    if (e.target === overlay) closePDF(); // click on backdrop closes
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && overlay.style.display === 'flex') closePDF();
  });
})();


</script>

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