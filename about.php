<?php include "includes/header.php"; ?>

<link rel="stylesheet" href="assets/css/about-slider.css">

<section class="about-slider-section">
  <div class="container">

    <div class="slider-shell">
      <!-- Left Arrow -->
      <button class="arrow" id="prevBtn" aria-label="Previous">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
          <path d="M15 18l-6-6 6-6" stroke="#2a1443" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </button>

      <!-- Card -->
      <div class="card" id="card">
        <div class="track" id="track">

          <article class="slide">
            <h2>Our Story</h2>
            <p>
              AB Pet Grooming was created for pet parents who want more than “just grooming”.
              We wanted a space that feels calm, premium, and truly pet-friendly — where every pet is handled gently,
              hygiene is non-negotiable, and comfort comes first.
              <br><br>
              From the first day, our focus has been simple: make grooming a stress-free experience.
              We believe every pet deserves patient handling, safe products, and a clean environment.
              That’s why we follow ethical grooming standards, careful sanitization, and a smooth process that pets can trust.
            </p>

            <div class="mini">
              <span class="pill">Premium Hygiene</span>
              <span class="pill">Gentle Handling</span>
              <span class="pill">Calm Experience</span>
            </div>
          </article>

          <article class="slide">
            <h2>Our Goal</h2>
            <p>
              Our goal is to deliver world-class grooming with consistent quality — for both dogs and cats.
              We aim to build long-term trust with pet parents through clear communication, transparent services,
              and results that feel premium every single time.
              <br><br>
              Whether it’s bathing, de-shedding, sanitary trimming, coat styling, or add-on care,
              our goal stays the same: safe techniques, comfortable pets, and clean finishing.
            </p>

            <div class="mini">
              <span class="pill">Consistent Quality</span>
              <span class="pill">Safe Products</span>
              <span class="pill">Premium Care</span>
            </div>
          </article>

          <article class="slide">
            <h2>Our Vision</h2>
            <p>
              Our vision is to set a new standard for modern pet grooming — where grooming is not rushed,
              where pets are respected, and where the experience is as important as the look.
              <br><br>
              We’re building AB Pet Grooming as a premium brand that combines ethical grooming, advanced techniques,
              and a soothing environment — comfort-first grooming with world-class professionalism.
            </p>

            <div class="mini">
              <span class="pill">Global Standards</span>
              <span class="pill">Ethical Grooming</span>
              <span class="pill">Premium Brand</span>
            </div>
          </article>

        </div>
      </div>

      <!-- Right Arrow -->
      <button class="arrow" id="nextBtn" aria-label="Next">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
          <path d="M9 6l6 6-6 6" stroke="#2a1443" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </button>
    </div>

    <!-- Dots -->
    <div class="dots" id="dots"></div>

  </div>
</section>

<script src="assets/js/about-slider.js"></script>
<section class="awardsStack">
  <div class="container">
    <div class="awardsHead">
      <h3>Awards & Journey</h3>
      <p>Championship moments, stage events, trophies, certificates and grooming highlights.</p>
    </div>

    <div class="stackWrap">
      <button class="stackBtn left" type="button">&#10094;</button>

      <div class="stackStage">
        <div class="stackTrack" id="slider">
          <div class="stackItem"><img src="assets/images/about/about.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about1.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about2.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about3.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about4.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about5.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about6.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about7.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about8.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about9.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about10.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about11.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about12.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about13.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about14.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about15.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about16.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about17.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about18.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about19.jpg" alt=""></div>
          <div class="stackItem"><img src="assets/images/about/about20.jpg" alt=""></div>
        </div>
      </div>

      <button class="stackBtn right" type="button">&#10095;</button>
    </div>

    <div class="stackDots" id="dots"></div>
  </div>
</section>

<section class="reelsSection">
  <div class="container">
    <div class="reelsHead">
      <h2>Watch Our Reels</h2>
      <p>Quick grooming highlights, transformations, happy pets and behind-the-scenes moments.</p>
    </div>

    <div class="reelsWrap">
      <button class="reelBtn reelPrev" type="button">&#10094;</button>

      <div class="reelsViewport">
        <div class="reelsTrack" id="reelsTrack">
          
          <div class="reelSlide">
            <div class="reelCard">
              <video class="reelVideo" controls playsinline preload="metadata" poster="assets/images/reels/reel1.jpg">
                <source src="assets/videos/reels/reel1.mp4" type="video/mp4">
              </video>
            </div>
          </div>

          <div class="reelSlide">
            <div class="reelCard">
              <video class="reelVideo" controls playsinline preload="metadata" poster="assets/images/reels/reel2.jpg">
                <source src="assets/videos/reels/reel2.mp4" type="video/mp4">
              </video>
            </div>
          </div>

          <div class="reelSlide">
            <div class="reelCard">
              <video class="reelVideo" controls playsinline preload="metadata" poster="assets/images/reels/reel3.jpg">
                <source src="assets/videos/reels/reel3.mp4" type="video/mp4">
              </video>
            </div>
          </div>

          <div class="reelSlide">
            <div class="reelCard">
              <video class="reelVideo" controls playsinline preload="metadata" poster="assets/images/reels/reel4.jpg">
                <source src="assets/videos/reels/reel4.mp4" type="video/mp4">
              </video>
            </div>
          </div>

          <div class="reelSlide">
            <div class="reelCard">
              <video class="reelVideo" controls playsinline preload="metadata" poster="assets/images/reels/reel5.jpg">
                <source src="assets/videos/reels/reel5.mp4" type="video/mp4">
              </video>
            </div>
          </div>

          <div class="reelSlide">
            <div class="reelCard">
              <video class="reelVideo" controls playsinline preload="metadata" poster="assets/images/reels/reel6.jpg">
                <source src="assets/videos/reels/reel6.mp4" type="video/mp4">
              </video>
            </div>
          </div>

        </div>
      </div>

      <button class="reelBtn reelNext" type="button">&#10095;</button>
    </div>

    <div class="reelsDots" id="reelsDots"></div>
  </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const track = document.getElementById("reelsTrack");
  const slides = Array.from(document.querySelectorAll(".reelSlide"));
  const prevBtn = document.querySelector(".reelPrev");
  const nextBtn = document.querySelector(".reelNext");
  const dotsWrap = document.getElementById("reelsDots");
  const videos = Array.from(document.querySelectorAll(".reelVideo"));

  if (!track || !slides.length || !prevBtn || !nextBtn || !dotsWrap) return;

  let currentIndex = 0;

  function getVisibleCount() {
    if (window.innerWidth <= 640) return 1;
    if (window.innerWidth <= 980) return 2;
    return 3;
  }

  function buildDots() {
    dotsWrap.innerHTML = "";
    slides.forEach((_, i) => {
      const dot = document.createElement("button");
      dot.className = "dot";
      dot.type = "button";
      dot.addEventListener("click", () => {
        currentIndex = i;
        updateSlider();
      });
      dotsWrap.appendChild(dot);
    });
  }

  function pauseAllVideos(exceptIndex = null) {
    videos.forEach((video, i) => {
      if (i !== exceptIndex) {
        video.pause();
      }
    });
  }

  function updateSlider() {
    const visibleCount = getVisibleCount();
    const slideWidth = 100 / visibleCount;

    slides.forEach(slide => {
      slide.classList.remove("is-center", "is-side");
      slide.style.flex = `0 0 ${slideWidth}%`;
    });

    const offset = currentIndex * slideWidth;
    track.style.transform = `translateX(-${offset}%)`;

    const dots = dotsWrap.querySelectorAll(".dot");
    dots.forEach(dot => dot.classList.remove("active"));
    if (dots[currentIndex]) dots[currentIndex].classList.add("active");

    if (visibleCount === 3) {
      slides.forEach((slide, i) => {
        if (i === currentIndex) {
          slide.classList.add("is-center");
        } else if (
          i === (currentIndex - 1 + slides.length) % slides.length ||
          i === (currentIndex + 1) % slides.length
        ) {
          slide.classList.add("is-side");
        }
      });
    }

    if (visibleCount === 2) {
      slides.forEach((slide, i) => {
        if (i === currentIndex || i === (currentIndex + 1) % slides.length) {
          slide.classList.add("is-side");
        }
      });
    }
  }

  nextBtn.addEventListener("click", () => {
    pauseAllVideos();
    if (currentIndex < slides.length - 1) {
      currentIndex++;
      updateSlider();
    }
  });

  prevBtn.addEventListener("click", () => {
    pauseAllVideos();
    if (currentIndex > 0) {
      currentIndex--;
      updateSlider();
    }
  });

  videos.forEach((video, index) => {
    video.addEventListener("play", () => {
      pauseAllVideos(index);
    });
  });

  window.addEventListener("resize", updateSlider);

  buildDots();
  updateSlider();
});
</script>

<section class="about-reviews-section">
  <div class="container">
    <h2>What Our Pet Parents Say</h2>
    <p class="about-review-sub">Real experiences shared by our happy customers.</p>

    <div class="about-reviews-grid">
      <?php
      include "includes/db.php";
      $result = mysqli_query($conn, "SELECT * FROM reviews WHERE status='Approved' ORDER BY id DESC LIMIT 7");

      if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
      ?>
        <div class="about-review-card">
          <div class="review-stars">
            <?php
              $rating = (int)$row['rating'];
              for($i=1; $i<=5; $i++){
                echo $i <= $rating ? "★" : "☆";
              }
            ?>
          </div>

          <p class="review-text">"<?php echo htmlspecialchars($row['review_text']); ?>"</p>

          <div class="review-meta">
            <h4><?php echo htmlspecialchars($row['customer_name']); ?></h4>
            <span>
              <?php echo htmlspecialchars($row['service_type']); ?>
              <?php if(!empty($row['pet_name'])){ ?>
                • <?php echo htmlspecialchars($row['pet_name']); ?>
              <?php } ?>
            </span>
          </div>
        </div>
      <?php
        }
      } else {
      ?>
        <p class="no-reviews">Approved reviews will appear here soon.</p>
      <?php } ?>
    </div>
  </div>
</section>
<script src="assets/js/journey-strip.js"></script>
<?php include "includes/footer.php"; ?>