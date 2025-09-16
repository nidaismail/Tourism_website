@extends('layout.layout')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Start Hero Section -->
     <x-hero subTitle='' img='assets/images/destination_header_bg2.jpg' title='RECHARGE, REFUEL & LEVEL UP ' />
    <!-- End Hero Section -->

    <!-- Start Blog Section -->
    <title>Refuel & Refresher FAQs</title>
    <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f9;
      margin: 0;
      padding: 0;
    }
    .faq-container {
      max-width: 900px;
      margin: 50px auto;
      padding: 20px;
      background-color: white;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
    }
    .faq-item {
      margin: 15px 0;
      border-bottom: 1px solid #ddd;
    }
    .faq-item:last-child {
      border-bottom: none;
    }
    .faq-title {
      background-color: #f2f2f2;
      padding: 15px;
      font-size: 18px;
      font-weight: bold;
      cursor: pointer;
      border: none;
      width: 100%;
      text-align: left;
      outline: none;
      border-radius: 8px;
    }
        .faq-title {
      background-color: #f2f2f2;
      padding: 15px;
      font-size: 18px;
      font-weight: bold;
      cursor: pointer;
      border: none;
      width: 100%;
      text-align: left;
      outline: none;
      border-radius: 8px;
      display: flex;
      justify-content: space-between; /* Aligns text to the left and sign to the right */
      align-items: center; /* Vertically aligns the sign */
    }
    
    .toggle-sign {
      font-size: 18px;
    }
 .faq-content {
  display: none;
  padding: 10px;
  background-color: #f1f1f1;
  border: 1px solid #ddd;
  border-radius: 5px;
  margin-top: 10px;
}

.faq-title.active + .faq-content {
  display: block;
}

.faq-title {
  background-color: #f7f7f7;
  padding: 12px;
  width: 100%;
  text-align: left;
  font-weight: bold;
  border: none;
  cursor: pointer;
  border-radius: 5px;
  font-size: 16px;
  position: relative;
}

.toggle-sign {
  float: right;
}

.bonus-section .bonus-heading {
  font-size: 20px;
  font-weight: bold;
  margin-bottom: 10px;
}

.bonus-section .bonus-paragraph {
  font-size: 16px;
  line-height: 1.6;
}
    .faq-title:hover {
      background-color: #e6e6e6;
    }
    .active .faq-content {
      display: block;
    }
    .active .faq-title {
      background-color: #e0e0e0;
    }
  </style>
</head>
<body>

<div class="faq-container">
  <div class="faq-item">
    <button class="faq-title">1. When is the trip?<span class="toggle-sign">+</span></button>
    <div class="faq-content"><b>June 10–18, 2025</b>, perfect timing during summer vacation! A great time for students to enjoy and explore!</div>
  </div>
  
  <div class="faq-item">
    <button class="faq-title">2. Where are we going?<span class="toggle-sign">+</span></button>
    <div class="faq-content"><b>Phuket and Thailand</b>, a tropical paradise! You’ll stay near beautiful beaches like Bang Tao and Surin, with easy access to Muay Thai gyms, scenic spots, and wellness centers.</div>
  </div>

  <div class="faq-item">
    <button class="faq-title">3. What hotels are included?<span class="toggle-sign">+</span></button>
    <div class="faq-content">
      You’ll stay at one of the following premium options (based on your group and preferences):
      <ul>
        <li>Botanic Boutique (1.2 miles from Bang Tao Beach)</li>
        <li>Surin (just 400 meters from Surin Beach)</li>
        <li>The Pavilions Phuket (a serene hilltop resort near Layan Beach)</li>
      </ul>
    </div>
  </div>

  <div class="faq-item">
    <button class="faq-title">4. What’s included in the PKR 349,999 package?<span class="toggle-sign">+</span></button>
    <div class="faq-content">
      <ul>
        <li>Visa processing</li>
        <li>Return Ticket from Pakistan</li>
        <li>Hotel stay with breakfast (6 nights)</li>
        <li>Travel insurance</li>
        <li>Daily activities (Muay Thai, yoga, massage/spa, hiking, tours)</li>
        <li>Group outings and local experiences</li>
        <li>Support and coordination throughout</li>
      </ul>
    </div>
  </div>

  <div class="faq-item">
    <button class="faq-title">5. Do I need experience in Muay Thai or fitness?<span class="toggle-sign">+</span></button></button>
    <div class="faq-content">No, not at all! The Muay Thai sessions are for beginners. Male participants will try <b>Muay Thai</b>, and Female participants can choose <b>yoga, spa, or fitness sessions</b> — totally your choice!</div>
  </div>

  <div class="faq-item">
    <button class="faq-title">6. Can females join?<span class="toggle-sign">+</span></button>
    <div class="faq-content">Yes, absolutely! This trip is perfect for both Males and Females. We have fun, relaxing, and active things planned for everyone.</div>
  </div>

  <div class="faq-item">
    <button class="faq-title">7. Is this suitable for students?<span class="toggle-sign">+</span></button>
    <div class="faq-content">Yes! This is ideal for university and college students looking for an exciting and productive summer break. It’s educational, healthy, and packed with new experiences.</div>
  </div>

  <div class="faq-item">
    <button class="faq-title">8. What about meals?<span class="toggle-sign">+</span></button>
    <div class="faq-content"><b>Breakfast is included every day.</b> For lunch and dinner, there are many halal and local food options nearby, we’ll help you find the best places to eat.</div>
  </div>

  <div class="faq-item">
    <button class="faq-title">9. Is the trip safe?<span class="toggle-sign">+</span></button>
    <div class="faq-content">Yes. Thailand is one of Asia’s top travel destinations. Our team is experienced, and travel insurance is included. Plus, group coordination ensures you’re never alone.</div>
  </div>

  <div class="faq-item">
    <button class="faq-title">10. What should I pack?<span class="toggle-sign">+</span></button>
    <div class="faq-content">
      <ul>
        <li>Activewear and beachwear</li>
        <li>Light, breathable clothing</li>
        <li>Sneakers or sports shoes</li>
        <li>Sunscreen and personal care items</li>
        <li>Any required personal medication</li>
      </ul>
    </div>
  </div>
  
<div class="faq-item">
  <button class="faq-title">11. How can I register?<span class="toggle-sign">+</span></button>
  <div class="faq-content">
    <p>
      <strong>Contact YN International Today!</strong><br>
      <i class="fas fa-phone"></i> 0333-5141885 | 051-8466100-2<br>
      <i class="fas fa-globe"></i> Visit: <a href="https://yninternational.com.pk" target="_blank">yninternational.com.pk</a><br>
      <i class="fab fa-instagram"></i> Follow us: @yninternationaltravels
    </p>
    <br>
    <p>
      Please submit a copy of your passport and pay a <strong>non-refundable fee of PKR 50,000</strong> to secure your spot.<br>
      The remaining balance of <strong>PKR 300,000</strong> is due by <span style="color: red; font-weight: bold;">May 20, 2025</span>.
    </p>
  </div>
</div>

<div class="faq-item">
  <button class="faq-title">12. What’s the deadline?<span class="toggle-sign">+</span></button>
  <div class="faq-content">
    Register by <span style="color: red; font-weight: bold;">May 20th, 2025</span>. Limited spots available, first come, first served!
  </div>
</div>

  <div class="faq-item">
    <button class="faq-title">13. Thai e-Visa Requirements (Handled by YN International):<span class="toggle-sign">+</span></button>
    <div class="faq-content">
      <strong>Mandatory Documents:</strong>
      <ul>
        <li>Valid passport (6+ months validity, 2 blank pages)</li>
        <li>Passport-size photos (35x45mm)</li>
        <li>CNIC copy</li>
        <li>Bank statement (last 6 months with PKR 350,000+ balance)</li>
        <li>Account maintenance letter (signed & stamped)</li>
      </ul>
      <strong>Additional (case-by-case):</strong>
      <ul>
        <li>Visa request letter (on company letterhead if employed)</li>
        <li>NTN certificate (if self-employed)</li>
        <li>Employment letter & salary slips</li>
        <li>Student ID/enrollment letter (if applicable)</li>
      </ul>
    </div>
  </div>
<div class="faq-item">
    <button class="faq-title">14. What are the flight schedules and durations?<span class="toggle-sign">+</span></button>
    <div class="faq-content">
      <p><b>Outbound – June 10, 2025:</b></p>
      <ul>
        <li>Islamabad to Sharjah: 6:00 AM – 8:15 AM (Duration: 2h 15m)</li>
        <li>Sharjah to Phuket: 10:15 PM – 7:55 AM (Next Day) (Duration: 9h 40m)</li>
       </ul>
       <p><b>Return – June 18, 2025:</b></p>
      <ul>
        <li>Bangkok to Sharjah: 6:25 PM – 9:50 PM (Duration: 5h 25m)</li>
        <li>Sharjah to Islamabad: 10:50 PM – 2:50 AM (Next Day) (Duration: 4h)</li>
       </ul>
    </div>
  </div>
  <div class="faq-item">
    <button class="faq-title">15. What should I expect during the Muay Thai training sessions?<span class="toggle-sign">+</span></button>
    <div class="faq-content">
        <ul>
        <li>Training takes place at Tiger Muay Thai Gym in Phuket.</li>
        <li>Beginner-level classes run daily from 8:00 AM to 10:00 AM.</li>
        <li>Gloves, hand wraps, and trainer guidance are included; however, shin guards are not provided.</li>
        <li>Female participants may choose yoga or fitness classes as an alternative.</li>
       </ul>
    </div>
  </div>
   <div class="faq-item">
    <button class="faq-title">16. Are there any complimentary/free activities?<span class="toggle-sign">+</span></button>
    <div class="faq-content">
        <p>Yes! The package includes access to several enjoyable no-cost activities:</p>
        <p><b>In Phuket:</b></p>
        <ul>
        <li>Beach volleyball at Bang Tao Beach</li>
        <li>Tranquil temple walks at Wat Bang Tao</li>
        </ul>
        <p><b>In Bangkok:</b></p>
        <ul>
        <li>Visits to night markets like Chatuchak or Patpong</li>
        <li>A peaceful stroll through Lumpini Park</li>
        </ul>
    </div>
  </div>
  <div class="faq-item">
    <button class="faq-title">17. Can I explore additional activities outside the itinerary?<span class="toggle-sign">+</span></button>
    <div class="faq-content">
        <p>Absolutely! Thailand offers a range of excursions and activities you can enjoy at your own expense.</p>
        <p><b>Popular in Phuket:</b></p>
        <ul>
        <li>Phi Phi Island Tour – Famous for snorkeling and white sand beaches</li>
        <li>James Bond Island – A scenic spot made famous by movies</li>
        <li>Scuba diving & coral reef snorkeling</li>
        </ul>
        <p><b>Popular in Bangkok:</b></p>
        <ul>
        <li>Floating Markets (e.g., Damnoen Saduak, Amphawa)</li>
        <li>Chao Phraya River Dinner Cruise – A luxury dining experience with night views</li>
        <li>Safari World & Marine Park – Great for wildlife enthusiasts</li>
        </ul>
    </div>
  </div>
  <div class="faq-item">
    <button class="faq-title">18. Can I explore additional activities outside the itinerary?<span class="toggle-sign">+</span></button>
    <div class="faq-content">
        <p>Absolutely! Thailand offers a range of excursions and activities you can enjoy at your own expense.</p>
        <p><b>Popular in Phuket:</b></p>
        <ul>
        <li>Phi Phi Island Tour – Famous for snorkeling and white sand beaches</li>
        <li>James Bond Island – A scenic spot made famous by movies</li>
        <li>Scuba diving & coral reef snorkeling</li>
        </ul>
        <p><b>Popular in Bangkok:</b></p>
        <ul>
        <li>Floating Markets (e.g., Damnoen Saduak, Amphawa)</li>
        <li>Chao Phraya River Dinner Cruise – A luxury dining experience with night views</li>
        <li>Safari World & Marine Park – Great for wildlife enthusiasts</li>
        </ul>
    </div>
  </div>
  <div class="faq-item">
    <button class="faq-title">19. Who are the key contacts for support during the trip?<span class="toggle-sign">+</span></button>
    <div class="faq-content">
        <p>Tour Director: <b>Mr. Ali Zaidi<br> +92 333 5965144 (Phone/WhatsApp)</b></p>
        <p>YN International Support (Islamabad Office): <br><b>Mr. Khalid Mehr +92 333 5141885 (Phone/WhatsApp)</b></p>
    </div>
  </div>
<div class="bonus-section" style="margin-top: 30px; padding: 30px; background: linear-gradient(135deg, #2c3e50, #4ca1af); border-radius: 12px; box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3); text-align: center;">
  <h3 class="bonus-heading" style="font-size: 30px; color: #ffffff; margin-bottom: 18px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.2px;">
    🎁 Bonus
  </h3>
  <p class="bonus-paragraph" style="font-size: 18px; color: #ecf0f1; line-height: 1.8; margin: 0;">
    This summer, don’t just relax… <strong style="color: #f39c12;">RECHARGE</strong>, 
    <strong style="color: #e67e22;">REFUEL</strong> and 
    <strong style="color: #e74c3c;">LEVEL UP</strong> your body & mind with <br>
    <span style="text-decoration: underline; color: #1abc9c;">YN International Travel & Tours </span>!
  </p>
</div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const faqButtons = document.querySelectorAll(".faq-title");
    
    faqButtons.forEach((btn) => {
      btn.addEventListener("click", function () {
        const content = this.nextElementSibling;
        const isActive = this.classList.contains("active");

        // Close all
        faqButtons.forEach(b => {
          b.classList.remove("active");
          b.querySelector(".toggle-sign").textContent = "+";
          if (b.nextElementSibling) b.nextElementSibling.style.display = "none";
        });

        // Open this one if not active
        if (!isActive) {
          this.classList.add("active");
          this.querySelector(".toggle-sign").textContent = "-";
          if (content) content.style.display = "block";
        }
      });
    });

    // ✅ Open the first FAQ item by default
    if (faqButtons.length > 0) {
      faqButtons[0].classList.add("active");
      faqButtons[0].querySelector(".toggle-sign").textContent = "-";
      if (faqButtons[0].nextElementSibling)
        faqButtons[0].nextElementSibling.style.display = "block";
    }
  });
</script>

<style>
  .faq-content {
    display: none;
  }
  
  .faq-content.active {
    display: block;
  }
</style>
    <!-- End Blog Section -->
     
  @endsection