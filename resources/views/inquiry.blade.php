@extends('layout.layout')

@section('content')
    <section class="cs_hero cs_style_1 cs_center cs_ripple_activate cs_primary_bg" data-src="assets/images/destination_header2_bg.jpg">
        <BR>
            </SECTION>
               {{-- Flash Message --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Error Messages --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Whoops! Something went wrong:</strong>
                    <ul class="mt-2 mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
<div class="container py-5">
    <div class="card shadow-lg border-0 rounded-4">
       <div class="card-header text-white rounded-top-4 py-4" style="background-color: #55c0a9;">
    <h3 class="mb-0 text-center" style="color: #ffffff;">Inquiry Form</h3>
</div>

        <div class="card-body p-4">

   

            <form action="{{ route('inquiry.submit') }}" method="POST">
                @csrf

                {{-- Full Name + Email --}}
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control form-control-lg rounded-3" name="full_name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control form-control-lg rounded-3" name="email" required>
                    </div>
                </div>

                {{-- Phone --}}
                <div class="mt-3">
                    <label class="form-label">Phone / WhatsApp Number</label>
                    <input type="text" class="form-control form-control-lg rounded-3" name="phone" placeholder="+92XXXXXXXXXX">
                    <small class="text-muted">Please specify if this is your WhatsApp number.</small>
                </div>

                {{-- Location + Destination --}}
                <div class="row g-3 mt-3">
                    <div class="col-md-6">
                        <label class="form-label">City / Country of Residence</label>
                        <input type="text" class="form-control form-control-lg rounded-3" name="location">
                    </div>
 <div class="col-md-6">
    <label class="form-label">Preferred Destination(s)</label>
    <select class="form-select form-select-lg rounded-3" name="destination" id="destinationSelect">
        <option selected disabled>Choose...</option>
        <option value="Dubai">Bangkok</option>
        <option value="Dubai">China</option>
        <option value="Dubai">Dubai</option>
        <option value="Malaysia">Indonesia</option>
        <option value="Malaysia">Malaysia</option>
        <option value="Saudi Arabia">Saudi Arabia</option>
        <option value="Saudi Arabia">Singapore</option>
         <option value="Saudi Arabia">South Korea</option>
         <option value="Turkey">Thailand</option> 
        <option value="Turkey">Türkiye</option>
        <option value="UK">UK</option>
        <option value="Turkey">USA</option>
        <option value="Other">Other</option>
    </select>

    <!-- Input field shown when "Other" is selected -->
    <div id="otherInputDiv" class="mt-3" style="display: none;">
        <input type="text"
               id="otherCountryInput"
               class="form-select form-select-lg rounded-3"
               placeholder="Enter country name">
    </div>
</div>
<script>
    const destinationSelect = document.getElementById('destinationSelect');
    const otherInputDiv = document.getElementById('otherInputDiv');
    const otherCountryInput = document.getElementById('otherCountryInput');

    destinationSelect.addEventListener('change', function () {
        if (this.value === 'Other') {
            otherInputDiv.style.display = 'block';
            otherCountryInput.value = '';
            otherCountryInput.focus();
        } else {
            otherInputDiv.style.display = 'none';
        }
    });

    otherCountryInput.addEventListener('blur', function () {
        const customValue = this.value.trim();
        if (customValue !== '') {
            // Remove if already added
            const existingOption = [...destinationSelect.options].find(opt => opt.value === customValue);
            if (!existingOption) {
                const newOption = new Option(customValue, customValue, true, true);
                destinationSelect.add(newOption);
            } else {
                destinationSelect.value = customValue;
            }
            otherInputDiv.style.display = 'none';
        } else {
            destinationSelect.value = '';
            otherInputDiv.style.display = 'none';
        }
    });
</script>
                {{-- Purpose --}}
                <div class="mt-4">
                    <label class="form-label">Purpose of Travel</label>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach(['Leisure', 'Medical Tourism', 'Corporate', 'Religious', 'Study', 'Other'] as $option)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="purpose[]" value="{{ $option }}" id="purpose_{{ $loop->index }}">
                                <label class="form-check-label" for="purpose_{{ $loop->index }}">{{ $option }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Travel Dates --}}
                <div class="row g-3 mt-3">
                    <div class="col-md-6">
                        <label class="form-label">Preferred Start Date</label>
                        <input type="date" class="form-control form-control-lg rounded-3" name="start_date">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Preferred End Date</label>
                        <input type="date" class="form-control form-control-lg rounded-3" name="end_date">
                    </div>
                </div>
                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <label for="travelers">Number of Travelers</label>
                            <input type="number" class="form-control" name="travelers" id="travelers" min="1" required>
                        </div>
                    </div>
                    
                    <div id="typeInputs" class="row g-3 mt-3" style="display:none;">
                      <div class="col-md-4">
                        <label class="form-label">Adult (18-50 Years)</label>
                        <input type="number" id="adult" name="traveler_counts[adult]" class="form-control form-control-lg rounded-3" min="0" value="0">
                    </div>
                     <div class="col-md-4">
                        <label class="form-label">Adult (Over 50 Years)</label>
                        <input type="number" id="senior" name="traveler_counts[senior]" class="form-control form-control-lg rounded-3" min="0" value="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Child (Under 18 Years)</label>
                        <input type="number" id="child" name="traveler_counts[child]" class="form-control form-control-lg rounded-3" min="0" value="0">
                    </div>
                    <!--<div class="col-md-4">-->
                    <!--    <label class="form-label">Senior</label>-->
                    <!--    <input type="number" id="senior" name="traveler_counts[senior]" class="form-control form-control-lg rounded-3" min="0" value="0">-->
                    <!--</div>-->
                        <div class="col-12">
                            <p id="travelerWarning" class="text-danger" style="display:none;">Total traveler types must match the number of travelers.</p>
                        </div>
                    </div>
                    
                    <script>
                        const travelerInput = document.getElementById('travelers');
                        const typeInputs = document.getElementById('typeInputs');
                        const warning = document.getElementById('travelerWarning');
                    
                        const adultInput = document.getElementById('adult');
                        const childInput = document.getElementById('child');
                        const seniorInput = document.getElementById('senior');
                    
                        // Show type fields when travelers > 0
                        travelerInput.addEventListener('input', function () {
                            const total = parseInt(this.value) || 0;
                    
                            if (total > 0) {
                                typeInputs.style.display = 'flex';
                            } else {
                                typeInputs.style.display = 'none';
                            }
                    
                            validateSum();
                        });
                    
                        // Validate sum of adult + child + senior
                        function validateSum() {
                            const total = parseInt(travelerInput.value) || 0;
                            const sum = 
                                (parseInt(adultInput.value) || 0) +
                                (parseInt(childInput.value) || 0) +
                                (parseInt(seniorInput.value) || 0);
                    
                            warning.style.display = sum === total ? 'none' : 'block';
                        }
                    
                        // Run validation when any type changes
                        [adultInput, childInput, seniorInput].forEach(input => {
                            input.addEventListener('input', validateSum);
                        });
                    </script>

                {{-- Accommodation --}}
                <div class="mt-3">
                   <label class="form-label">Accommodation Preferences</label>
       <textarea class="form-control rounded-3" name="accommodation" rows="2" placeholder="e.g. 3-star hotel, shared room, apartment">{{ old('accommodation', $inquiry->accommodation ?? '') }}</textarea>
                </div>

                {{-- Services --}}
                <div class="mt-3">
                    <label class="form-label">Required Services</label>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach(['Flight', 'Hotel', 'Visa', 'Insurance', 'Ground Transport', 'Other'] as $service)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="services[]" value="{{ $service }}" id="service_{{ $loop->index }}">
                                <label class="form-check-label" for="service_{{ $loop->index }}">{{ $service }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Medical --}}
                <div class="mt-3">
                    <label class="form-label">Medical Requirements (if relevant)</label>
                    <textarea class="form-control rounded-3" name="medical" rows="2"></textarea>
                </div>

                {{-- Budget --}}
                <div class="mt-3">
                    <label class="form-label">Budget Estimate</label>
                    <input type="text" class="form-control form-control-lg rounded-3" name="budget" placeholder="e.g. USD 2000 - 3000">
                </div>

                {{-- Comments --}}
                <div class="mt-3">
                    <label class="form-label">Additional Comments / Special Requests</label>
                    <textarea class="form-control rounded-3" name="comments" rows="3"></textarea>
                </div>
        
                        {{-- Referral --}}
        <!-- Dropdown -->
        <div class="mt-3">
            <label class="form-label">How Did You Hear About Us?</label>
            <select class="form-select form-select-lg rounded-3" name="referral" id="referralSelect">
                <option value="">Select</option>
                <option value="Website">Website</option>
                <option value="Social Media">Social Media</option>
                <option value="Referral">Referral</option>
                <option value="Search">Search</option>
                <option value="Advertisement">Advertisement</option>
                <option value="Other">Other</option>
            </select>
        </div>
        
        <!-- Social Media Fields -->
        <div class="mt-3" id="socialMediaDetails" style="display: none;">
            <label class="form-label">Which Platform?</label>
            <select class="form-select rounded-3" name="social_platform">
                <option value="">Select Platform</option>
                <option value="Facebook">Facebook</option>
                <option value="Instagram">Instagram</option>
                <option value="LinkedIn">LinkedIn</option>
                <option value="YouTube">YouTube</option>
                <option value="TikTok">TikTok</option>
            </select>
        
            <label class="form-label mt-2">Your Social Media Handle / Profile Link</label>
           <input type="text" class="form-control rounded-3" name="social_handle" placeholder="@username or profile link">
        
            <!-- Message Note -->
            <div id="socialNote" class="alert alert-info mt-3" style="display: none;">
                <i class="fa fa-info-circle me-1"></i>
                We may use your provided handle to tag you in future updates, campaigns, or shoutouts on our official pages.
            </div>
        </div>
        
        <!-- JavaScript -->
        <script>
        document.addEventListener("DOMContentLoaded", function () {
            const referralSelect = document.getElementById("referralSelect");
            const socialMediaDetails = document.getElementById("socialMediaDetails");
            const socialNote = document.getElementById("socialNote");
        
            referralSelect.addEventListener("change", function () {
                if (this.value === "Social Media") {
                    socialMediaDetails.style.display = "block";
                    socialNote.style.display = "block";
                } else {
                    socialMediaDetails.style.display = "none";
                    socialNote.style.display = "none";
                }
            });
        });
        </script>


                {{-- Agree --}}
                <div class="form-check mt-4">
                    <input type="checkbox" class="form-check-input" name="agree" required id="agreeCheck">
                    <label class="form-check-label" for="agreeCheck">
                        I agree to be contacted by YN International regarding inquiries and promotional offers.
                    </label>
                </div>

                {{-- Submit --}}
                <div class="text-center mt-4">
                    <button type="submit" 
                class="btn btn-lg rounded-pill px-5 shadow" 
                style="background-color: #55c0a9; color: #ffffff; border: none;">
            Submit Inquiry
        </button>
                </div>
            </form>
</div>
        </div>
    </div>
</div>
@endsection