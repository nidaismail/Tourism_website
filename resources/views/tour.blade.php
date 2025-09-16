@extends('layout.layout')

@section('content')

    <!-- Start Hero Section -->
    <x-hero subTitle='Modern & Beautiful Travel Theme' img='assets/images/tour_header_bg.jpeg' title='Popular Tours Packagess' />
    <!-- End Hero Section -->
 <div id="noResultsMessage" style="display: none; text-align: center; font-size: 16px; color: #ff0000; padding: 20px; background-color: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px; margin-top: 20px;">
  <p>No results found</p>
</div>
    <!-- Start Package Section -->
    <section>
    <div class="cs_height_140 cs_height_lg_80"></div>
        <div id="contentArea">
        <div class="search-item">
      <div class="container">
        <div class="row cs_gap_y_24">
          <div class="col-lg-4">
            <div class="cs_card cs_style_3 cs_white_bg">
              <a href="{{ route('tourdetails') }}" class="cs_card_thumb position-relative cs_zoom">
                <img src="assets/images/package_img_5.jpeg" alt="Package Thumb" class="cs_zoom_in">
                <div class="cs_package_badge cs_fs_18 cs_semibold cs_primary_color cs_primary_font position-absolute">3 Day 2 Night</div>
              </a>
              <div class="cs_card_content">
                <h2 class="cs_card_title cs_fs_24 cs_semibold"><a href="{{ route('tourdetails') }}">Beauty of Solomon Island</a></h2>
                <p class="cs_card_subtitle mb-0"><i class="fa-solid fa-globe cs_accent_color"></i> Africa Portugal Mexico</p>
                <hr>
                <div class="cs_card_action">
                  <span class="cs_card_price cs_fs_24 cs_semibold cs_primary_color cs_primary_font mb-0">$4500</span>
                  <a href="{{ route('tourdetails') }}" class="cs_btn cs_style_1 cs_fs_18 cs_semibold"> Book Now</a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="cs_card cs_style_3 cs_white_bg">
              <a href="{{ route('tourdetails') }}" class="cs_card_thumb position-relative cs_zoom">
                <img src="assets/images/package_img_6.jpeg" alt="Package Thumb" class="cs_zoom_in">
                <div class="cs_package_badge cs_fs_18 cs_semibold cs_primary_color cs_primary_font position-absolute">3 Day 2 Night</div>
              </a>
              <div class="cs_card_content">
                <h2 class="cs_card_title cs_fs_24 cs_semibold"><a href="{{ route('tourdetails') }}">Believe In Your Mexico</a></h2>
                <p class="cs_card_subtitle mb-0"><i class="fa-solid fa-globe cs_accent_color"></i> Paris, France </p>
                <hr>
                <div class="cs_card_action">
                  <span class="cs_card_price cs_fs_24 cs_semibold cs_primary_color cs_primary_font mb-0">$4500</span>
                  <a href="{{ route('tourdetails') }}" class="cs_btn cs_style_1 cs_fs_18 cs_semibold"> Book Now</a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="cs_card cs_style_3 cs_white_bg">
              <a href="{{ route('tourdetails') }}" class="cs_card_thumb position-relative cs_zoom">
                <img src="assets/images/package_img_7.jpeg" alt="Package Thumb" class="cs_zoom_in">
                <div class="cs_package_badge cs_fs_18 cs_semibold cs_primary_color cs_primary_font position-absolute">3 Day 2 Night</div>
              </a>
              <div class="cs_card_content">
                <h2 class="cs_card_title cs_fs_24 cs_semibold"><a href="{{ route('tourdetails') }}">Proof That Bahamas Beauty</a></h2>
                <p class="cs_card_subtitle mb-0"><i class="fa-solid fa-globe cs_accent_color"></i> Rome, Italy</p>
                <hr>
                <div class="cs_card_action">
                  <span class="cs_card_price cs_fs_24 cs_semibold cs_primary_color cs_primary_font mb-0">$4500</span>
                  <a href="{{ route('tourdetails') }}" class="cs_btn cs_style_1 cs_fs_18 cs_semibold"> Book Now</a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="cs_card cs_style_3 cs_white_bg">
              <a href="{{ route('tourdetails') }}" class="cs_card_thumb position-relative cs_zoom">
                <img src="assets/images/package_img_8.jpeg" alt="Package Thumb" class="cs_zoom_in">
                <div class="cs_package_badge cs_fs_18 cs_semibold cs_primary_color cs_primary_font position-absolute">3 Day 2 Night</div>
              </a>
              <div class="cs_card_content">
                <h2 class="cs_card_title cs_fs_24 cs_semibold"><a href="{{ route('tourdetails') }}">Famous for its skyscrapers</a></h2>
                <p class="cs_card_subtitle mb-0"><i class="fa-solid fa-globe cs_accent_color"></i>New York City, USA</p>
                <hr>
                <div class="cs_card_action">
                  <span class="cs_card_price cs_fs_24 cs_semibold cs_primary_color cs_primary_font mb-0">$4500</span>
                  <a href="{{ route('tourdetails') }}" class="cs_btn cs_style_1 cs_fs_18 cs_semibold"> Book Now</a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="cs_card cs_style_3 cs_white_bg">
              <a href="{{ route('tourdetails') }}" class="cs_card_thumb position-relative cs_zoom">
                <img src="assets/images/package_img_9.jpeg" alt="Package Thumb" class="cs_zoom_in">
                <div class="cs_package_badge cs_fs_18 cs_semibold cs_primary_color cs_primary_font position-absolute">3 Day 2 Night</div>
              </a>
              <div class="cs_card_content">
                <h2 class="cs_card_title cs_fs_24 cs_semibold"><a href="{{ route('tourdetails') }}">An ancient Incan city</a></h2>
                <p class="cs_card_subtitle mb-0"><i class="fa-solid fa-globe cs_accent_color"></i> Machu Picchu, Peru</p>
                <hr>
                <div class="cs_card_action">
                  <span class="cs_card_price cs_fs_24 cs_semibold cs_primary_color cs_primary_font mb-0">$4500</span>
                  <a href="{{ route('tourdetails') }}" class="cs_btn cs_style_1 cs_fs_18 cs_semibold"> Book Now</a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="cs_card cs_style_3 cs_white_bg">
              <a href="{{ route('tourdetails') }}" class="cs_card_thumb position-relative cs_zoom">
                <img src="assets/images/package_img_4.jpeg" alt="Package Thumb" class="cs_zoom_in">
                <div class="cs_package_badge cs_fs_18 cs_semibold cs_primary_color cs_primary_font position-absolute">3 Day 2 Night</div>
              </a>
              <div class="cs_card_content">
                <h2 class="cs_card_title cs_fs_24 cs_semibold"><a href="{{ route('tourdetails') }}">Famous for its whitewashed</a></h2>
                <p class="cs_card_subtitle mb-0"><i class="fa-solid fa-globe cs_accent_color"></i> Santorini, Greece</p>
                <hr>
                <div class="cs_card_action">
                  <span class="cs_card_price cs_fs_24 cs_semibold cs_primary_color cs_primary_font mb-0">$4500</span>
                  <a href="{{ route('tourdetails') }}" class="cs_btn cs_style_1 cs_fs_18 cs_semibold"> Book Now</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      </div>
      </div>
      <div class="cs_height_140 cs_height_lg_80"></div>
    </section>
    <!-- End Package Section -->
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
  