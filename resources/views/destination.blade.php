@extends('layout.layout')

@section('content')

    <!-- Start Hero Section -->
    <x-hero subTitle='' img='assets/images/destinations/destination_banner2.jpg' title='International & National Destinations'/>
    <!-- End Hero Section -->
     <div id="noResultsMessage" style="display: none; text-align: center; font-size: 16px; color: #ff0000; padding: 20px; background-color: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px; margin-top: 20px;">
  <p>No results found</p>
</div>
    <!-- Start destination Section -->
    <section>
      <div class="cs_height_140 cs_height_lg_80"></div>
       <div id="contentArea">
        <div class="search-item">
      <div class="container">
          <h2 style="padding-bottom:80px; color:#004080;" align="center">International Destinations</h2>
        <div class="cs_grid_1">
          <div class="cs_grid_item">
            <a href="#" class="cs_card cs_style_2 cs_zoom position-relative cs_radius_8">
              <div class="cs_card_thumb w-100 h-100">
                <img src="assets/images/destinations/destination_1.jpg" alt="Card Image" class="w-100 h-100 cs_zoom_in">
              </div>
              <div class="cs_card_content position-absolute">
                  <span style="background-color: #f2f2f2; padding: 14px 18px; border-radius: 4px; font-size:20px;">Eiffel Tower, France</span>
                <!--<h3 class="cs_card_title cs_fs_35 cs_medium cs_white_color">Eiffel Tower, France</h3>-->
                <!--<p class="cs_card_subtitle cs_fs_18 cs_medium cs_white_color mb-0">Paris, 24 Trips</p>-->
              </div>
            </a>
          </div>
          <div class="cs_grid_item">
            <a href="#" class="cs_card cs_style_2 cs_zoom position-relative cs_radius_8">
              <div class="cs_card_thumb w-100 h-100">
                <img src="assets/images/destinations/destination_2.jpg" alt="Card Image" class="w-100 h-100 cs_zoom_in">
              </div>
              <div class="cs_card_content position-absolute">
                  <span style="background-color: #f2f2f2; padding: 14px 18px; border-radius: 4px; font-size:16px;">The Grand Palace Bankgkok</span>
                <!--<h3 class="cs_card_title cs_fs_35 cs_medium cs_white_color">-->
                <!--  The Grand Palace Bankgkok</h3>-->
                <!--<p class="cs_card_subtitle cs_fs_18 cs_medium cs_white_color mb-0">-->
                <!-- Prydelands, 100 Trips</p>-->
              </div>
            </a>
          </div>
          <div class="cs_grid_item">
            <a href="#" class="cs_card cs_style_2 cs_zoom position-relative cs_radius_8">
              <div class="cs_card_thumb w-100 h-100">
                <img src="assets/images/destinations/destination_3.jpg" alt="Card Image" class="w-100 h-100 cs_zoom_in">
              </div>
              <div class="cs_card_content position-absolute">
                  <span style="background-color: #f2f2f2; padding: 14px 18px; border-radius: 4px; font-size:16px;">Statue of Liberty New York</span>
                <!--<h3 class="cs_card_title cs_fs_35 cs_medium cs_white_color">Statue of Liberty New York </h3>-->
                <!--<p class="cs_card_subtitle cs_fs_18 cs_medium cs_white_color mb-0">Bangkok</p>-->
              </div>
            </a>
          </div>
          <div class="cs_grid_item">
            <a href="#" class="cs_card cs_style_2 cs_zoom position-relative cs_radius_8">
              <div class="cs_card_thumb w-100 h-100">
                <img src="assets/images/destinations/destination_4.jpg" alt="Card Image" class="w-100 h-100 cs_zoom_in">
              </div>
              <div class="cs_card_content position-absolute">
                 <span style="background-color: #f2f2f2; padding: 14px 18px; border-radius: 4px; font-size:16px;">Victoria Harbour Hong Kong</span> 
                <!--<h3 class="cs_card_title cs_fs_35 cs_medium cs_white_color">Victoria Harbour Hong Kong</h3>-->
                <!--<p class="cs_card_subtitle cs_fs_18 cs_medium cs_white_color mb-0">Thailand, 20 Trips</p>-->
              </div>
            </a>
          </div>
          <div class="cs_grid_item">
            <a href="#" class="cs_card cs_style_2 cs_zoom position-relative cs_radius_8">
              <div class="cs_card_thumb w-100 h-100">
                <img src="assets/images/destinations/destination_5.jpg" alt="Card Image" class="w-100 h-100 cs_zoom_in">
              </div>
              <div class="cs_card_content position-absolute">
                 <span style="background-color: #f2f2f2; padding: 14px 18px; border-radius: 4px; font-size:18px;">Blue Mosque Turkey</span>   
                <!--<h3 class="cs_card_title cs_fs_35 cs_medium cs_white_color">Blue Mosque Turkey</h3>-->
                <!--<p class="cs_card_subtitle cs_fs_18 cs_medium cs_white_color mb-0">Thailand, 50 Trips</p>-->
              </div>
            </a>
          </div>
          <div class="cs_grid_item">
            <a href="#" class="cs_card cs_style_2 cs_zoom position-relative cs_radius_8">
              <div class="cs_card_thumb w-100 h-100">
                <img src="assets/images/destinations/destination_6.jpg" alt="Card Image" class="w-100 h-100 cs_zoom_in">
              </div>
              <div class="cs_card_content position-absolute">
                  <span style="background-color: #f2f2f2; padding: 14px 18px; border-radius: 4px; font-size:16px;">Dubai Palm Jumeirah Atlantis UAE</span>   
                <!--<h3 class="cs_card_title cs_fs_35 cs_medium cs_white_color">-->
                <!--  Dubai Palm Jumeirah Atlantis UAE</h3>-->
                <!--<p class="cs_card_subtitle cs_fs_18 cs_medium cs_white_color mb-0">-->
                <!-- Prydelands, 120 Trips</p>-->
              </div>
            </a>
          </div>
          <div class="cs_grid_item">
            <a href="#" class="cs_card cs_style_2 cs_zoom position-relative cs_radius_8">
              <div class="cs_card_thumb w-100 h-100">
                <img src="assets/images/destinations/destination_7.jpg" alt="Card Image" class="w-100 h-100 cs_zoom_in">
              </div>
              <div class="cs_card_content position-absolute">
                  <span style="background-color: #f2f2f2; padding: 14px 18px; border-radius: 4px; font-size:13px;">Westminster Palace Big Ben Clock Tower London</span>   
                <!--<h4 class="cs_card_title cs_fs_35 cs_medium cs_white_color">Westminster Palace Big Ben Clock Tower London</h4>-->
                <!--<p class="cs_card_subtitle cs_fs_18 cs_medium cs_white_color mb-0">Paris, 24 Trips</p>-->
              </div>
            </a>
          </div>
        </div>
      </div>
       </div>
      </div>
      <div class="cs_height_140 cs_height_lg_80"></div>
    </section>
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
    <!-- End destination Section -->
   
  @endsection