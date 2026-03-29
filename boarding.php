<?php include "includes/header.php"; ?>

<style>
:root{
  --royal:#7158a6;
  --royal-dark:#53397f;
  --royal-light:#c78ae0;
  --lavender:#f6f0fb;
  --lavender-2:#fbf8fe;
  --text:#241437;
  --muted:#76678a;
  --white:#ffffff;
  --border:#ece3f5;
  --shadow:0 18px 45px rgba(80,50,120,0.10);
  --radius-xl:30px;
  --radius-lg:22px;
  --radius-md:16px;
}

*{
  box-sizing:border-box;
}

body{
  background:#fff;
  color:var(--text);
}

.boarding-page{
  background:linear-gradient(180deg,#fbf8fe 0%, #ffffff 35%);
}

.boarding-container{
  width:min(1180px, calc(100% - 40px));
  margin:0 auto;
}

/* HERO */
.boarding-hero{
  position:relative;
  min-height:620px;
  display:flex;
  align-items:center;
  justify-content:center;
  text-align:center;
  overflow:hidden;
  background:
    linear-gradient(rgba(36,20,55,0.35), rgba(36,20,55,0.28)),
    url("assets/images/boarding/hero-bg.jpg") center/cover no-repeat;
}

.boarding-hero::after{
  content:"";
  position:absolute;
  inset:0;
  background:
    radial-gradient(circle at 20% 30%, rgba(140,80,220,0.35), transparent 22%),
    radial-gradient(circle at 80% 25%, rgba(180,120,235,0.28), transparent 20%),
    radial-gradient(circle at 50% 60%, rgba(255,255,255,0.12), transparent 30%);
  pointer-events:none;
}

.hero-inner{
  position:relative;
  z-index:2;
  max-width:980px;
  padding:60px 20px;
}

.hero-top{
  color:#d8b48a;
  font-size:clamp(28px,4vw,66px);
  font-weight:700;
  letter-spacing:1px;
  margin-bottom:14px;
  font-family: Georgia, "Times New Roman", serif;
}

.hero-main{
  color:#fff;
  font-size:clamp(40px,6vw,88px);
  line-height:1.03;
  margin:0 0 16px;
  font-weight:800;
  font-family: Georgia, "Times New Roman", serif;
}

.hero-sub{
  color:rgba(255,255,255,0.92);
  font-size:clamp(18px,2vw,26px);
  line-height:1.6;
  margin:0 auto;
  max-width:900px;
}

.hero-crown{
  font-size:44px;
  color:#ffcf57;
  margin:8px 0 4px;
}

/* SECTION COMMON */
.section{
  padding:90px 0;
}

.section-head{
  text-align:center;
  max-width:900px;
  margin:0 auto 50px;
}

.section-icon{
  font-size:28px;
  color:#c66be3;
  margin-bottom:10px;
}

.section-title{
  font-size:clamp(34px,4.2vw,64px);
  line-height:1.12;
  margin:0 0 14px;
  font-weight:700;
  color:var(--text);
  font-family: Georgia, "Times New Roman", serif;
}

.section-sub{
  font-size:clamp(17px,2vw,24px);
  line-height:1.7;
  color:var(--muted);
  margin:0 auto;
  max-width:980px;
}

/* INCLUDED */
.included-grid{
  display:grid;
  grid-template-columns:repeat(4,1fr);
  gap:24px;
  margin-top:20px;
}

.included-card{
  text-align:center;
  padding:18px 12px;
}

.included-icon{
  width:72px;
  height:72px;
  margin:0 auto 16px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  background:linear-gradient(135deg,#d48bea,#b36de1);
  color:#fff;
  font-size:28px;
  box-shadow:var(--shadow);
}

.included-card h3{
  margin:0;
  font-size:19px;
  color:#403050;
  font-weight:600;
}

/* MEMBERSHIP */
.membership-wrap{
  padding-top:20px;
}

.membership-head{
  text-align:center;
  margin-bottom:28px;
}

.membership-head h2{
  font-size:clamp(34px,4vw,62px);
  margin:0 0 10px;
  font-family: Georgia, "Times New Roman", serif;
  font-weight:700;
}

.membership-head p{
  color:var(--muted);
  font-size:clamp(17px,2vw,23px);
  margin:0;
}

.boarding-toggle{
  width:max-content;
  margin:0 auto 34px;
  background:#f3eef9;
  border-radius:18px;
  padding:8px;
  display:flex;
  gap:8px;
}

.boarding-tab{
  border:none;
  background:transparent;
  padding:14px 28px;
  border-radius:14px;
  font-size:18px;
  font-weight:700;
  color:#6e6280;
  cursor:pointer;
  transition:.25s ease;
}

.boarding-tab.active{
  background:linear-gradient(135deg,#8a46db,#b85add);
  color:#fff;
  box-shadow:0 10px 24px rgba(138,70,219,0.22);
}

.plan-panel{
  display:none;
}

.plan-panel.active{
  display:block;
}

.plan-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:22px;
}

.plan-card{
  background:#fbf8fd;
  border:1px solid var(--border);
  border-radius:26px;
  padding:24px 26px;
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:20px;
  position:relative;
}

.plan-card.outline{
  background:#fff;
  border:2px solid #c7b6dd;
}

.plan-badge{
  position:absolute;
  right:18px;
  top:-12px;
  background:#a448df;
  color:#fff;
  font-size:14px;
  font-weight:700;
  padding:8px 14px;
  border-radius:999px;
}

.plan-left{
  display:flex;
  align-items:center;
  gap:18px;
}

.plan-icon{
  width:62px;
  height:62px;
  border-radius:18px;
  background:linear-gradient(135deg,#cb7be7,#a54fe0);
  display:flex;
  align-items:center;
  justify-content:center;
  color:#fff;
  font-size:26px;
  flex-shrink:0;
}

.plan-text h3{
  margin:0 0 6px;
  font-size:26px;
  font-family: Georgia, "Times New Roman", serif;
  font-weight:700;
}

.plan-text p{
  margin:0;
  color:var(--muted);
  font-size:17px;
}

.plan-price{
  font-size:28px;
  font-weight:700;
  color:#9f61d8;
  font-family: Georgia, "Times New Roman", serif;
  white-space:nowrap;
}

/* ADDITIONAL OPTIONS */
.additional-wrap{
  margin-top:28px;
}

.additional-wrap h3{
  margin:0 0 20px;
  font-size:28px;
  font-family: Georgia, "Times New Roman", serif;
}

.option-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:18px;
}

.option-card{
  background:#fff;
  border:1px solid var(--border);
  border-radius:20px;
  padding:18px 22px;
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:18px;
}

.option-card h4{
  margin:0 0 6px;
  font-size:18px;
  font-weight:700;
}

.option-card p{
  margin:0;
  color:var(--muted);
  font-size:15px;
}

.option-card .option-price{
  color:#9f61d8;
  font-size:22px;
  font-weight:700;
  font-family: Georgia, "Times New Roman", serif;
  white-space:nowrap;
}

.criteria-row{
  margin-top:34px;
  display:flex;
  justify-content:center;
  gap:60px;
  flex-wrap:wrap;
  color:#8a77a3;
  font-size:18px;
  font-weight:600;
}

.criteria-row span{
  display:flex;
  align-items:center;
  gap:10px;
}

/* CAT CARD */
.cat-card-wrap{
  padding:70px 0 100px;
}

.cat-card{
  max-width:700px;
  margin:0 auto;
  background:#fbf6fd;
  border:1px solid var(--border);
  border-radius:30px;
  padding:42px 34px;
  text-align:center;
  box-shadow:var(--shadow);
}

.cat-circle{
  width:92px;
  height:92px;
  border-radius:50%;
  margin:0 auto 24px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:40px;
  color:#fff;
  background:linear-gradient(135deg,#b255df,#8d45dc);
}

.cat-card h2{
  margin:0 0 8px;
  font-size:54px;
  font-family: Georgia, "Times New Roman", serif;
  font-weight:700;
}

.cat-card .cat-sub{
  color:var(--muted);
  font-size:22px;
  margin-bottom:20px;
}

.cat-price{
  font-size:62px;
  font-family: Georgia, "Times New Roman", serif;
  color:#a560e0;
  margin:0 0 6px;
  font-weight:700;
}

.cat-price small{
  font-size:26px;
  color:#7f7092;
}

.cat-desc{
  color:var(--muted);
  font-size:20px;
  line-height:1.7;
  max-width:600px;
  margin:0 auto;
}

/* CTA */
.boarding-cta{
  text-align:center;
  margin-top:40px;
}

.boarding-cta a{
  display:inline-block;
  padding:14px 26px;
  border-radius:999px;
  background:linear-gradient(135deg,#8a46db,#b85add);
  color:#fff;
  text-decoration:none;
  font-size:18px;
  font-weight:700;
  box-shadow:0 14px 26px rgba(138,70,219,0.22);
}

.boarding-cta a:hover{
  transform:translateY(-2px);
}

/* RESPONSIVE */
@media (max-width: 980px){
  .included-grid,
  .plan-grid,
  .option-grid{
    grid-template-columns:1fr 1fr;
  }

  .hero-main{
    font-size:56px;
  }

  .hero-top{
    font-size:42px;
  }
}

@media (max-width: 700px){
  .boarding-hero{
    min-height:520px;
  }

  .included-grid,
  .plan-grid,
  .option-grid{
    grid-template-columns:1fr;
  }

  .plan-card,
  .option-card{
    flex-direction:column;
    align-items:flex-start;
  }

  .plan-price,
  .option-card .option-price{
    margin-left:80px;
  }

  .section{
    padding:70px 0;
  }

  .cat-card{
    padding:30px 20px;
  }

  .cat-card h2{
    font-size:40px;
  }

  .cat-price{
    font-size:48px;
  }

  .criteria-row{
    gap:18px;
    align-items:flex-start;
    justify-content:flex-start;
  }
}
</style>

<section class="boarding-page">

  <!-- HERO -->
  <section class="boarding-hero">
    <div class="hero-inner">
      <div class="hero-top">PREMIUM PET BOARDING</div>
      <div class="hero-crown">♕</div>
      <h1 class="hero-main">Royal Pet Boarding</h1>
      <p class="hero-sub">Big on Love. Big on Savings. — A regal stay for your furry royalty.</p>
    </div>
  </section>

  <!-- HOME AWAY -->
  <section class="section">
    <div class="boarding-container">
      <div class="section-head">
        <div class="section-icon">✦</div>
        <h2 class="section-title">A Home Away From Home</h2>
        <p class="section-sub">
          At AB Pet Grooming, we treat every pet like royalty. Whether you’re away for a day or a month, your furry companion will enjoy personalized care, freshly cooked meals, daily walks, and plenty of love in a safe, comfortable environment.
        </p>
      </div>

      <div class="section-head" style="margin-top:70px; margin-bottom:34px;">
        <h2 class="section-title" style="font-size:52px;">What's Included</h2>
      </div>

      <div class="included-grid">
        <div class="included-card">
          <div class="included-icon">🎥</div>
          <h3>Daily Video Updates</h3>
        </div>

        <div class="included-card">
          <div class="included-icon">🍽</div>
          <h3>Customized Feeding</h3>
        </div>

        <div class="included-card">
          <div class="included-icon">🍲</div>
          <h3>Freshly Cooked Food</h3>
        </div>

        <div class="included-card">
          <div class="included-icon">🐾</div>
          <h3>3× Daily Walks</h3>
        </div>
      </div>
    </div>
  </section>

  <!-- MEMBERSHIP -->
  <section class="section membership-wrap">
    <div class="boarding-container">

      <div class="membership-head">
        <h2>Membership Plans</h2>
        <p>Find the perfect plan for your pet's royal stay</p>
      </div>

      <div class="boarding-toggle">
        <button class="boarding-tab active" data-target="dogsPanel">🐶 Dogs</button>
        <button class="boarding-tab" data-target="catsPanel">🐱 Cats</button>
      </div>

      <!-- DOGS -->
      <div class="plan-panel active" id="dogsPanel">
        <div class="plan-grid">
          <div class="plan-card">
            <div class="plan-left">
              <div class="plan-icon">🕒</div>
              <div class="plan-text">
                <h3>Day Boarding</h3>
                <p>12 Hours in a Day</p>
              </div>
            </div>
            <div class="plan-price">₹800</div>
          </div>

          <div class="plan-card">
            <div class="plan-left">
              <div class="plan-icon">🏠</div>
              <div class="plan-text">
                <h3>Per Day</h3>
                <p>24 Hours in a Day</p>
              </div>
            </div>
            <div class="plan-price">₹1,200</div>
          </div>

          <div class="plan-card">
            <div class="plan-badge">Popular</div>
            <div class="plan-left">
              <div class="plan-icon">⭐</div>
              <div class="plan-text">
                <h3>Silver Plan</h3>
                <p>10 Days · Save ₹2,000</p>
              </div>
            </div>
            <div class="plan-price">₹10,000</div>
          </div>

          <div class="plan-card outline">
            <div class="plan-badge">Best Value</div>
            <div class="plan-left">
              <div class="plan-icon">♕</div>
              <div class="plan-text">
                <h3>Gold Plan</h3>
                <p>20 Days · Save ₹4,000</p>
              </div>
            </div>
            <div class="plan-price">₹20,000</div>
          </div>

          <div class="plan-card">
            <div class="plan-left">
              <div class="plan-icon">💎</div>
              <div class="plan-text">
                <h3>Diamond Plan</h3>
                <p>30 Days / Year · Save ₹4,000</p>
              </div>
            </div>
            <div class="plan-price">₹32,000</div>
          </div>

          <div class="plan-card">
            <div class="plan-badge">Premium</div>
            <div class="plan-left">
              <div class="plan-icon">🏅</div>
              <div class="plan-text">
                <h3>Platinum Plan</h3>
                <p>60 Days / Year · Save ₹12,000</p>
              </div>
            </div>
            <div class="plan-price">₹60,000</div>
          </div>
        </div>

        <div class="additional-wrap">
          <h3>Additional Options</h3>

          <div class="option-grid">
            <div class="option-card">
              <div>
                <h4>Long Term (1 Year)</h4>
                <p>365 Days · Save ₹38,000</p>
              </div>
              <div class="option-price">₹3,99,999</div>
            </div>

            <div class="option-card">
              <div>
                <h4>Luxury Room</h4>
                <p>Per Day</p>
              </div>
              <div class="option-price">₹1,500</div>
            </div>

            <div class="option-card">
              <div>
                <h4>Playtime Only</h4>
                <p>6 Hours</p>
              </div>
              <div class="option-price">₹500</div>
            </div>

            <div class="option-card">
              <div>
                <h4>Giant Breed</h4>
                <p>Per Day</p>
              </div>
              <div class="option-price">₹1,500</div>
            </div>
          </div>

          <div class="criteria-row">
            <span>⬡ Pet must be vaccinated</span>
            <span>✳ Pet must be tick & parasite-free</span>
          </div>
        </div>

        <div class="boarding-cta">
          <a href="book-appointment.php">Book Dog Boarding</a>
        </div>
      </div>

      <!-- CATS -->
      <div class="plan-panel" id="catsPanel">
        <div class="cat-card-wrap">
          <div class="cat-card">
            <div class="cat-circle">🐱</div>
            <h2>Cat Boarding</h2>
            <div class="cat-sub">Per Day (without food)</div>
            <div class="cat-price">₹300<small>/day</small></div>
            <p class="cat-desc">
              Includes daily care, safe enclosure & lots of love. Food can be arranged on request.
            </p>
          </div>

          <div class="criteria-row" style="margin-top:34px;">
            <span>⬡ Pet must be vaccinated</span>
            <span>✳ Pet must be tick & parasite-free</span>
          </div>

          <div class="boarding-cta">
            <a href="book-appointment.php">Book Cat Boarding</a>
          </div>
        </div>
      </div>

    </div>
  </section>

</section>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const tabs = document.querySelectorAll(".boarding-tab");
  const panels = document.querySelectorAll(".plan-panel");

  tabs.forEach(tab => {
    tab.addEventListener("click", function () {
      tabs.forEach(t => t.classList.remove("active"));
      panels.forEach(p => p.classList.remove("active"));

      this.classList.add("active");
      const target = document.getElementById(this.dataset.target);
      if (target) target.classList.add("active");
    });
  });
});
</script>

<?php include "includes/footer.php"; ?>