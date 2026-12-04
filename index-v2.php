<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Distance Learning & Online Education | PGDM & MBA Courses at MITSDE</title>
  <!-- TEST PAGE (Best-Fit Finder) — keep out of search results -->
  <meta name="robots" content="noindex, nofollow" />


  <meta name="description"
      content="MIT School of Distance Education, an AICTE approved distance learning institution providing PGDM courses it is equivalent to online MBA courses." />
  <meta name="keywords"
      content="mitsde, distance learning mba, online learning mba, distance learning center, online mba courses, online mba programs, online learning, Distance Education, online education , distance learning courses, PGDM Courses, MBA Programs, MBA colleges, online colleges, online school, online mba programs, best online colleges, online college courses, MIT School of Distance Education " />

      <!-- CANONICAL TAG -->

  <link rel="canonical" href="https://mitsde.com" />

  <!-- CANONICAL TAG -->

  <!--  Linked and Facebook OG Tag -->
  <meta property="og:title" content="Distance Learning Courses | Distance MBA Colleges | Online MBA Courses | MITSDE">
  <meta property="og:site_name" content="MIT School of Distance Education">
  <meta property="og:url" content="https://mitsde.com/">
  <meta property="og:description"
      content="MIT School of Distance Education, an AICTE approved distance learning institution providing PG courses it is equivalent to online MBA courses.">
  <meta property="og:type" content="website">
  <meta property="og:image" content="https://mitsde.com/assets-new/images/logo_mitsde.png">
  <!-- / OG TAG -->

  <meta name="twitter:card" content="summary" />
  <meta name="twitter:site" content="@MITSDE1" />
  <meta name="twitter:title" content="Distance Learning & Online Education | PGDM & MBA Courses at MITSDE" />
  <meta name="twitter:description"
      content="MIT School of Distance Education, an AICTE approved distance learning institution providing PGDM courses it is equivalent to online MBA courses" />
  <meta name="twitter:image"
      content="https://mitsde.com/assets-new/images/logo_mitsde.png" />

  <link rel="icon" type="image/png" href="assets-new/images/favicon-mit.ico" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="css-new/styles.css" />
<?php include "5-common-seo-tag-1.php" ?>
</head>

<body>
  <?php include "5-common-seo-tag-2.php" ?>
  <?php include "header-new.php" ?>

  <section class="hero">

    <video class="hero-video" id="heroVideo" autoplay muted loop playsinline preload="auto" poster="assets-new/images/hero-poster.webp">
      <source src="assets-new/images/hero-bg-480.mp4" type="video/mp4" media="(max-width: 768px)">
      <source src="assets-new/images/hero-bg-720.mp4" type="video/mp4">
    </video>
    <script>
      // Start the hero video as soon as it can play; if autoplay was blocked, retry on first interaction
      (function () {
        var v = document.getElementById('heroVideo');
        if (!v) return;
        v.muted = true;
        function tryPlay() { var p = v.play(); if (p && p.catch) p.catch(function () {}); }
        v.addEventListener('canplay', tryPlay, { once: true });
        ['touchstart', 'scroll', 'click'].forEach(function (evt) {
          window.addEventListener(evt, function () { if (v.paused) tryPlay(); }, { once: true, passive: true });
        });
      })();
    </script>
    <div class="hero-video-overlay"></div>

    <div class="container">
      <div class="hero-background"></div>

      <h1 class="hero-title">AI-Aligned Curriculum</h1>

      <div class="hero-content">
        <div class="center-graphic">
          <img src="assets-new/images/man-in-middle-desk.webp" alt="Career Acceleration Arrow" class="arrow-man" />
        </div>
      </div>

      <div class="hero-cta-container">
        <!-- Subtitle and button always visible above the cards -->
        <h2 class="section-heading">
          AI-Embedded
          <span class="text-orange">Career Acceleration</span><br />for Working
          Professionals
        </h2>
        <button type="button" class="btn-primary" id="blueprint-btn" data-bs-toggle="modal" data-bs-target="#bfModal">
          Find Your Best-Fit Programme
        </button>

        <!-- Scroll strip: wraps ONLY the two card groups -->
        <div class="cards-scroll-strip">
          <div class="floating-cards left">
            <!-- Video card 1 (woman with headset) -->
            <!-- <div class="mini-card">
              <img class="mc-bg" src="assets-new/images/video-card-img1.jpg" alt="Intro Video" />
              <div class="mc-overlay" style="background: rgba(0, 0, 0, 0.12)"></div>
              <div class="mc-play">
                <div class="mc-play-tri"></div>
              </div>
            </div> -->

            <a href="placement" class="text-dark"><div class="mini-card">
              <img class="mc-bg" src="assets-new/images/placement-mini-bg.webp" alt="Placement" />
              <div class="mc-title">
                <!-- <div class="mc-title-big">AI</div> -->
                <div class="mc-title-sm">Placement</div>
              </div>
              <div class="mc-label">Know More</div>
            </div></a>

            <!-- AI Masterclass orange card -->
            <a href="ai-masterclass" class="text-dark"><div class="mini-card">
              <img class="mc-bg" src="assets-new/images/ai-card-bg.jpg" alt="AI Masterclass" />
              <div class="mc-overlay" style="background: rgba(255, 87, 0, 0.72)"></div>
              <div class="mc-title">
                <div class="mc-title-big text-start">AI</div>
                <div class="mc-title-sm">Masterclass</div>
              </div>
              <div class="mc-label">Know More</div>
            </div></a>
          </div>
          <div class="floating-cards right">
            <!-- Success Stories video card -->
            <a href="testimonials" class="text-dark"><div class="mini-card">
              <img class="mc-bg" src="assets-new/images/video-card-img2.jpg" alt="Success Stories" />
              <div class="mc-overlay" style="background: rgba(0, 0, 0, 0.18)"></div>
              <div class="mc-play">
                <div class="mc-play-tri"></div>
              </div>
              <div class="mc-label">Success Stories</div>
            </div></a>

            <!-- Corporate Upscaling orange card -->
            <a href="global-exposure" class="text-dark"><div class="mini-card">
              <img class="mc-bg" src="assets-new/images/international-card-bg.webp" alt="Global Exposure" />
              <div class="mc-overlay" style="background: rgba(255, 87, 0, 0.72)"></div>
              <!-- CSBE logo white -->
              <div class="mc-title" style="top: 25%; left:30%;">
                <img src="assets-new/images/plane-logo.png" alt="Global Exposure" style="
                    height: 100%;
                    object-fit: contain;
                    filter: brightness(0) invert(1);
                  " />
              </div>
              <div class="mc-title">
                <div class="mc-title-sm text-start">Global</div>
                <div class="mc-title-sm text-start">Exposure</div>
              </div>
              <div class="mc-label">Know More</div>
            </div></a>
          </div>
        </div><!-- /.cards-scroll-strip -->
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="social-proof">
        <div class="learners-section">
          <h3>
            <strong>10M+ Learners</strong><br /><span class="sub-text">have reaped benefits from our programs</span>
          </h3>
          <div class="learner-track-wrap">
            <div class="learner-track">
              <div class="learner-item">
                <!-- <div class="logo-wrap">
                  <img src="assets-new/images/learners/flipkart.webp" alt="flipkart-logo" class="company-logo" />
                </div> -->
                <div class="photo-wrap">
                  <img src="assets-new/images/learners/amol-narayan.webp" alt="Learner" class="learner-photo" />
                </div>
                <a class="learner-li" href="https://www.linkedin.com/in/amol-rathod-6a5836290/" target="_blank" rel="noopener noreferrer"><i
                    class="fab fa-linkedin-in"></i></a>
              </div>
              <div class="learner-item">
                <!-- <div class="logo-wrap">
                  <img src="assets-new/images/learners/patterns.webp" alt="patterns-logo" class="company-logo" />
                </div> -->
                <div class="photo-wrap">
                  <img src="assets-new/images/learners/darshan-sonawane.webp" alt="Learner" class="learner-photo" />
                </div>
                <a class="learner-li" href="https://www.linkedin.com/in/darshan-sonawane-778048103/" target="_blank" rel="noopener noreferrer"><i
                    class="fab fa-linkedin-in"></i></a>
              </div>
              <div class="learner-item">
                <!-- <div class="logo-wrap">
                  <img src="assets-new/images/learners/tech-mahindra.webp" alt="tech-mahindra-logo" class="company-logo" />
                </div> -->
                <div class="photo-wrap">
                  <img src="assets-new/images/learners/kruti-paranjpe.webp" alt="Learner" class="learner-photo" />
                </div>
                <a class="learner-li" href="https://www.linkedin.com/in/kruti-paranjpe-59b329165/" target="_blank" rel="noopener noreferrer"><i
                    class="fab fa-linkedin-in"></i></a>
              </div>
              <div class="learner-item">
                <!-- <div class="logo-wrap">
                  <img src="assets-new/images/learners/accenture.webp" alt="accenture-logo" class="company-logo" />
                </div> -->
                <div class="photo-wrap">
                  <img src="assets-new/images/learners/shantanu-nipankar.webp" alt="Learner" class="learner-photo" />
                </div>
                <a class="learner-li" href="https://www.linkedin.com/in/shantanu-nipankar-b9b810202/" target="_blank" rel="noopener noreferrer"><i
                    class="fab fa-linkedin-in"></i></a>
              </div>
              <div class="learner-item">
                <!-- <div class="logo-wrap">
                  <img src="assets-new/images/learners/omadus.webp" alt="omadus-logo" class="company-logo" />
                </div> -->
                <div class="photo-wrap">
                  <img src="assets-new/images/learners/vaishnavi-bhoite.webp" alt="Learner" class="learner-photo" />
                </div>
                <a class="learner-li" href="https://www.linkedin.com/in/vaishnavi-bhoite-0991a1306/" target="_blank" rel="noopener noreferrer"><i
                    class="fab fa-linkedin-in"></i></a>
              </div>
              <div class="learner-item">
                <!-- <div class="logo-wrap">
                  <img src="assets-new/images/learners/e-team.webp" alt="e-team-logo" class="company-logo" />
                </div> -->
                <div class="photo-wrap">
                  <img src="assets-new/images/learners/vivek-nehe.webp" alt="Learner" class="learner-photo" />
                </div>
                <a class="learner-li" href="https://www.linkedin.com/in/viveknehe/" target="_blank" rel="noopener noreferrer"><i
                    class="fab fa-linkedin-in"></i></a>
              </div>
            </div>
          </div>
        </div>

        <div class="trust-badges">
          <div class="google-review">
            <img src="assets-new/images/google-reviews.png" alt="Google Reviews" class="badge-img" />
            <div class="vertical-divider-1"></div>
            <div class="rating">
              <h4 class="js-counter" data-count="4.8" data-suffix="/5" data-decimals="1">4.8/5</h4>
              <p class="js-counter" data-count="10000" data-suffix=" Reviews">10000 Reviews</p>
            </div>
          </div>
          <div class="vertical-divider-2 d-lg-block d-md-none"></div>
          <div class="aicte-badge">
            <img src="assets-new/images/aicte-badge.png" alt="AICTE Badge" class="badge-img" />
            <p>
              <strong>APPROVED BY<br />AICTE,<br />GOVT. OF INDIA</strong>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ── Section: Become the AI-Fluent Professional ── -->
  <section class="ai-stages-section">
    <div class="container">
      <div class="stage-section-intro">
        <h2 class="section-heading">Become the <span class="text-orange">AI-Fluent Professional</span></h2>
        <p class="section-sub">We design FREE AI transformation systems along with your desired program.</p>
      </div>
      <div class="stages-grid">

        <!-- Stage 1: AI Foundation -->
        <div class="stage-card">
          <div class="stage-card-top">
            <img class="stage-plus" src="assets-new/images/star-icon.png" alt="">
            <span class="stage-label">Stage 1</span>
          </div>
          <h3 class="stage-title g1">AI Foundation</h3>
          <img src="assets-new/images/stage-1.jpg" alt="AI Foundation" class="stage-img" />
          <p class="stage-desc">AI Mindset + Prompt Engineering for Business Output</p>
          <span class="stage-badge">Free - every learner</span>
          <p class="sub-text">What the Learner Becomes:</p>
          <span class="stage-outcome">AI-Ready Professional</span>
        </div>

        <!-- Stage 2: AI Intermediate -->
        <div class="stage-card">
          <div class="stage-card-top">
            <img class="stage-plus" src="assets-new/images/star-icon.png" alt="">
            <span class="stage-label">Stage 2</span>
          </div>
          <h3 class="stage-title g2">AI Intermediate</h3>
          <img src="assets-new/images/stage-2.jpg" alt="AI Intermediate" class="stage-img" />
          <p class="stage-desc">Domain-contextualised AI module + workplace artifact</p>
          <p class="sub-text">What the Learner Becomes:</p>
          <span class="stage-outcome">AI-Enabled Task Optimiser</span>
        </div>

        <!-- Stage 3: AI Specialist -->
        <div class="stage-card">
          <div class="stage-card-top">
            <img class="stage-plus" src="assets-new/images/star-icon.png" alt="">
            <span class="stage-label">Stage 3</span>
          </div>
          <h3 class="stage-title g3">AI Specialist</h3>
          <img src="assets-new/images/stage-3.jpg" alt="AI Specialist" class="stage-img" />
          <p class="stage-desc">Advanced specialisation + leadership artifact</p>
          <p class="sub-text">What the Learner Becomes:</p>
          <span class="stage-outcome">AI Workflow Builder</span>
        </div>

        <!-- Stage 4: AI Mastery -->
        <div class="stage-card">
          <div class="stage-card-top">
            <img class="stage-plus" src="assets-new/images/star-icon.png" alt="">
            <span class="stage-label">Stage 4</span>
          </div>
          <h3 class="stage-title g4">AI Mastery</h3>
          <img src="assets-new/images/stage-4.jpg" alt="AI Mastery" class="stage-img" />
          <p class="stage-desc">Capstone with measurable business impact</p>
          <p class="sub-text">What the Learner Becomes:</p>
          <span class="stage-outcome">AI Strategy Architect</span>
        </div>

      </div>
    </div>
  </section>

  <!-- ── Section: What Makes This Different ── -->
  <section class="diff-section">
    <div class="container">
      <h2 class="section-heading">What Makes This <span class="text-orange">Different</span></h2>
      <div class="diff-grid">

        <div class="diff-card">
          <h3 class="card-title">Made for Your Field</h3>
          <p class="sub-text">How Meta-Learning in Online Education Helps Students Study Smarter</p>
        </div>

        <div class="diff-card">
          <h3 class="card-title">Real Work, Not Just a Test</h3>
          <p class="sub-text">Every certificate comes with something you actually built and used at work.</p>
        </div>

        <div class="diff-card">
          <h3 class="card-title">Level by Level, No Skipping</h3>
          <p class="sub-text">You must finish each level before moving to the next. That's what makes it valuable.</p>
        </div>

      </div>
    </div>
  </section>

  <!-- ── Section: AI Quiz – Not Sure What's Next ── -->
  <section class="ai-quiz-section">
    <div class="container">
      <div class="quiz-layout">

        <!-- Left: copy -->
        <div class="quiz-left">
          <h2 class="section-heading">
            Not Sure What's Next?<br>
            <span class="text-orange">Let Our AI Figure It Out</span>
          </h2>
          <p class="mb-3">Answer a few quick questions and get a AI-personalized recommendation tailored to your
            goals, background, and ambitions.</p>
          <button class="btn-primary" data-bs-toggle="modal" data-bs-target="#eqModal" id="quizAdviceBtn">Take Expert Advice</button>
        </div>

        <!-- Right: quiz card -->
        <div class="quiz-right">
          <!-- Cube: decorative, floats outside card -->

          <div class="quiz-card" id="quizCard">
            <div class="quiz-cube">
              <img src="assets-new/images/rubiks-cube.gif" alt="AI Cube" />
            </div>
            <div class="quiz-card-header">
              <span class="quiz-question-text" id="quizQuestion"></span>
              <div class="quiz-nav">
                <button class="quiz-nav-btn" id="quizPrev" aria-label="Previous">&#8249;</button>
                <button class="quiz-nav-btn" id="quizNext" aria-label="Next">&#8250;</button>
              </div>
            </div>
            <div class="quiz-body">
              <ul class="quiz-options" id="quizOptions"></ul>
            </div>
            <div class="quiz-dots" id="quizDots"></div>
          </div>

          <!-- FORM PANEL -->
          <div class="quiz-form-panel" id="quizFormPanel">
            <div class="qfp-left">
              <h3 class="qfp-heading">Where should we send your recommendation?</h3>
              <p class="qfp-sub">Please fill your details</p>
            </div>
            <div class="qfp-right">
              <form id="quizLeadForm" name="quizLeadForm" novalidate accept-charset="utf-8">
                <input type="hidden" name="csrf_test_name" value="e678298614a47d7e40efe0ccaf02b49c">
                <input type="hidden" name="product_id3" value="0">
                <input type="hidden" name="request_type3" value="Enquiry">
                <input type="hidden" name="submitthirdcontact" value="submitthirdcontact">
                <input type="hidden" name="Divice" value="<?php echo $divice; ?>">
                <input type="hidden" name="PageName" value="Homepage Quiz">
                <input type="hidden" name="latitude" value="">
                <input type="hidden" name="longitude" value="">
                <input type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;opacity:0;pointer-events:none;">
                <div class="eq-field">
                  <i class="fa-solid fa-user eq-icon"></i>
                  <input type="text" name="first_name3" class="eq-input" placeholder="Full Name *" validate="Required|Full Name*" autocomplete="off">
                </div>
                <div class="eq-field">
                  <i class="fa-solid fa-envelope eq-icon"></i>
                  <input type="email" name="email3" class="eq-input" placeholder="Email Address *" validate="Email|Email*" autocomplete="off">
                </div>
                <div class="eq-field">
                  <i class="fa-solid fa-phone eq-icon"></i>
                  <input type="tel" name="MobileNumber" class="eq-input" placeholder="Mobile Number *" maxlength="10" validate="Required|Phone|Phone*" autocomplete="off">
                </div>
                <div class="eq-field">
                  <i class="fa-solid fa-location-dot eq-icon"></i>
                  <select name="state" class="eq-input eq-select" validate="Required|State|State*">
                    <option value="">Select State *</option>
                    <option value="Andhra Pradesh">Andhra Pradesh</option><option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                    <option value="Arunachal Pradesh">Arunachal Pradesh</option><option value="Assam">Assam</option><option value="Bihar">Bihar</option>
                    <option value="Chandigarh">Chandigarh</option><option value="Chhattisgarh">Chhattisgarh</option><option value="Dadar and Nagar Haveli">Dadar and Nagar Haveli</option>
                    <option value="Daman and Diu">Daman and Diu</option><option value="Delhi">Delhi</option><option value="Lakshadweep">Lakshadweep</option>
                    <option value="Puducherry">Puducherry</option><option value="Goa">Goa</option><option value="Gujarat">Gujarat</option>
                    <option value="Haryana">Haryana</option><option value="Himachal Pradesh">Himachal Pradesh</option><option value="Jammu and Kashmir">Jammu and Kashmir</option>
                    <option value="Jharkhand">Jharkhand</option><option value="Karnataka">Karnataka</option><option value="Kerala">Kerala</option>
                    <option value="Madhya Pradesh">Madhya Pradesh</option><option value="Maharashtra">Maharashtra</option><option value="Manipur">Manipur</option>
                    <option value="Meghalaya">Meghalaya</option><option value="Mizoram">Mizoram</option><option value="Nagaland">Nagaland</option>
                    <option value="Odisha">Odisha</option><option value="Punjab">Punjab</option><option value="Rajasthan">Rajasthan</option>
                    <option value="Sikkim">Sikkim</option><option value="Tamil Nadu">Tamil Nadu</option><option value="Telangana">Telangana</option>
                    <option value="Tripura">Tripura</option><option value="Uttar Pradesh">Uttar Pradesh</option><option value="Uttarakhand">Uttarakhand</option>
                    <option value="West Bengal">West Bengal</option>
                  </select>
                </div>
                <div class="eq-field">
                  <i class="fa-solid fa-graduation-cap eq-icon"></i>
                  <select name="HQ" class="eq-input eq-select" validate="Required|HQ*">
                    <option value="">Highest Qualification *</option>
                    <option value="graduation">Graduation</option>
                    <option value="post graduation">Post Graduation</option>
                    <option value="Diploma">Diploma</option>
                  </select>
                </div>
                <button type="button" id="quizSubmitBtn" class="eq-submit" onclick="validate('quizLeadForm')">Register Now</button>
              </form>
            </div>
          </div>

          <!-- THANKS PANEL -->
          <div class="quiz-thanks-panel" id="quizThanksPanel">
            <div class="qtp-check"><i class="fa-solid fa-check"></i></div>
            <h2 class="qtp-heading">Thanks, <span id="quizLeadName">there</span> you're all set!</h2>
            <p class="qtp-body">Based on your answers, our academic advisor is preparing a personalised Career Acceleration path for you. Our expert will reach out within 24 hours to walk you through what fits best for your goals.</p>
            <div class="qtp-actions">
              <!-- <button class="qtp-btn-dark">Talk to an Expert Now</button> -->
              <a href="tel:+9112207207" class="qtp-btn-dark">Talk to an Expert Now</a>
              <a href="./#program-section" class="qtp-btn-outline">Explore Programs</a>
            </div>
          </div>

        </div>

      </div>
    </div>
  </section>

  <script>
    (function () {
      var quizData = [
        {
          question: "What best describes you right now?",
          options: ["Student (School / College)", "Fresh Graduate", "Working Professional", "Career Switcher", "Entrepreneur / Freelancer", "Other"]
        },
        {
          question: "What is your current field?",
          options: ["Technology / IT", "Finance & Banking", "Marketing & Sales", "Healthcare", "Education", "Other"]
        },
        {
          question: "What is your primary goal?",
          options: ["Get a promotion", "Switch careers", "Start a business", "Improve my skills", "Land a new job", "Other"]
        },
        {
          question: "How many hours per week can you dedicate?",
          options: ["1–3 hours", "4–6 hours", "7–10 hours", "10+ hours"]
        },
        {
          question: "What's your preferred learning style?",
          options: ["Self-paced online", "Live weekend sessions", "Blended (both)", "One-on-one mentoring"]
        }
      ];

      var currentQ = 0;
      var answers = new Array(quizData.length).fill(null);
      var advanceTimer = null;

      function renderQuiz() {
        var q = quizData[currentQ];

        document.getElementById("quizQuestion").textContent = q.question;

        var list = document.getElementById("quizOptions");
        list.innerHTML = "";
        q.options.forEach(function (opt, i) {
          var li = document.createElement("li");
          li.className = "quiz-option" + (answers[currentQ] === i ? " selected" : "");
          li.textContent = opt;
          li.addEventListener("click", function () { selectOption(i); });
          list.appendChild(li);
        });

        var dotsEl = document.getElementById("quizDots");
        dotsEl.innerHTML = "";
        quizData.forEach(function (_, i) {
          var dot = document.createElement("span");
          var cls = "quiz-dot";
          if (i === currentQ) cls += " active";
          else if (answers[i] !== null) cls += " answered";
          dot.className = cls;
          (function (idx) {
            dot.addEventListener("click", function () { currentQ = idx; renderQuiz(); });
          })(i);
          dotsEl.appendChild(dot);
        });

        document.getElementById("quizPrev").disabled = (currentQ === 0);
        document.getElementById("quizNext").disabled = (currentQ === quizData.length - 1);
      }

      function selectOption(index) {
        if (advanceTimer) clearTimeout(advanceTimer);
        answers[currentQ] = index;
        renderQuiz();
        if (currentQ < quizData.length - 1) {
          advanceTimer = setTimeout(function () { currentQ++; renderQuiz(); }, 420);
        } else {
          advanceTimer = setTimeout(showQuizForm, 600);
        }
      }

      document.getElementById("quizPrev").addEventListener("click", function () {
        if (currentQ > 0) { currentQ--; renderQuiz(); }
      });
      document.getElementById("quizNext").addEventListener("click", function () {
        if (currentQ < quizData.length - 1) { currentQ++; renderQuiz(); }
      });

      document.getElementById("quizAdviceBtn").addEventListener("click", function () {
        document.getElementById("quizOptions").scrollIntoView({ behavior: "smooth", block: "center" });
      });

      renderQuiz();
    })();

    function showQuizForm() {
      document.getElementById('quizCard').style.display = 'none';
      document.getElementById('quizFormPanel').style.display = 'flex';
    }

    function showQuizThanks(firstName) {
      document.getElementById('quizLeadName').textContent = firstName || 'there';
      document.getElementById('quizFormPanel').style.display = 'none';
      document.getElementById('quizThanksPanel').style.display = 'flex';
    }
  </script>

  <!-- ── Section: Programs Designed for AI-Powered Leaders ── -->
  <section class="programs-section" id="program-section">

    <div class="container">

      <!-- Heading -->
      <div class="program-heading mb-5">

        <h2 class="section-heading">
          Programs Designed for
          <span>AI-Powered Leaders</span>
        </h2>

        <p>
          Every program is AICTE-approved, industry-built, and
          structured for professionals who want to upgrade with this AI revolution
        </p>

        <span class="trajectory-text">
          Choose your trajectory.
        </span>

      </div>

      <div class="programSwiper">

        <div class="swiper-wrapper">

          <!-- CARD 1 -->

          <div class="swiper-slide">

            <div class="program-card">

              <div class="program-banner">

                <!-- Background -->

                <img src="assets-new/images/program-1-bg.png" class="program-bg" alt="">

                <!-- Orange Overlay -->

                <!-- <div class="program-overlay"></div> -->

                <!-- Character -->

                <img src="assets-new/images/program-1.png" class="program-character" alt="">

              </div>

              <div class="program-content">

                <h3 class="card-title">
                  Dual Degree Program
                </h3>

                <div class="mb-3">
                  <p class="sub-text">Duration - 27 Months</p>
                  <p class="sub-text">Eligibility - Graduation</p>
                </div>

                <div class="program-explore">
                  <a href="pgdm-executive-emba-dual-program" class="btn-card">
                    Explore More
                  </a>
                </div>

              </div>

            </div>

          </div>

          <!-- CARD 2 -->

          <div class="swiper-slide">

            <div class="program-card">

              <div class="program-banner">

                <img src="assets-new/images/program-2-bg.png" class="program-bg">

                <!-- <div class="program-overlay"></div> -->

                <img src="assets-new/images/program-2.png" class="program-character">

              </div>

              <div class="program-content">

                <h3 class="card-title">
                  Post Graduate Diploma In Management (Executive)
                </h3>

                <div class="mb-3">
                  <p class="sub-text">Duration - 15 Months</p>
                  <p class="sub-text">Eligibility - Any graduate having 5+ years of work experience</p>
                </div>

                <div class="program-explore">
                  <a href="post-graduate-diploma-in-management-executive" class="btn-card">
                    Explore More
                  </a>
                </div>

              </div>

            </div>

          </div>

          <!-- CARD 3 -->

          <div class="swiper-slide">

            <div class="program-card">

              <div class="program-banner">

                <img src="assets-new/images/program-3-bg.png" class="program-bg">

                <!-- <div class="program-overlay"></div> -->

                <img src="assets-new/images/program-3.png" class="program-character">

              </div>

              <div class="program-content">

                <h3 class="card-title">
                  Post Graduate Diploma In Management
                </h3>

                <div class="mb-3">
                  <p class="sub-text">Duration - 24 Months</p>
                  <p class="sub-text">Eligibility - Graduation</p>
                </div>

                <div class="program-explore">
                  <a href="post-graduate-diploma-in-management" class="btn-card">
                    Explore More
                  </a>
                </div>

              </div>

            </div>

          </div>

          <!-- CARD 4 -->

          <div class="swiper-slide">

            <div class="program-card">

              <div class="program-banner">

                <img src="assets-new/images/program-1-bg.png" class="program-bg">

                <!-- <div class="program-overlay"></div> -->

                <img src="assets-new/images/program-4.webp" class="program-character">

              </div>

              <div class="program-content">

                <h3 class="card-title">
                  Post Graduate Certificate in Management
                </h3>

                <div class="mb-3">
                  <p class="sub-text">Duration - 12 Months</p>
                  <p class="sub-text">Eligibility - Graduation</p>
                </div>

                <div class="program-explore">
                  <a href="post-graduate-certificate-in-management" class="btn-card">
                    Explore More
                  </a>
                </div>

              </div>

            </div>

          </div>

          <!-- CARD 5 -->

          <div class="swiper-slide">

            <div class="program-card">

              <div class="program-banner">

                <img src="assets-new/images/program-2-bg.png" class="program-bg">

                <!-- <div class="program-overlay"></div> -->

                <img src="assets-new/images/program-5.webp" class="program-character">

              </div>

              <div class="program-content">

                <h3 class="card-title">
                  Post Graduate Diploma in Business Administration
                </h3>

                <div class="mb-3">
                  <p class="sub-text">Duration - 24 Months</p>
                  <p class="sub-text">Eligibility - Graduation</p>
                </div>

                <div class="program-explore">
                  <a href="post-graduate-diploma-in-business-administration" class="btn-card">
                    Explore More
                  </a>
                </div>

              </div>

            </div>

          </div>

          <!-- CARD 6 -->

          <div class="swiper-slide">

            <div class="program-card">

              <div class="program-banner">

                <img src="assets-new/images/program-3-bg.png" class="program-bg">

                <!-- <div class="program-overlay"></div> -->

                <img src="assets-new/images/program-6.webp" class="program-character">

              </div>

              <div class="program-content">

                <h3 class="card-title">
                  EMBA Programs in India
                </h3>

                <div class="mb-3">
                  <p class="sub-text">Duration - 24 Months</p>
                  <p class="sub-text">Eligibility - Graduation</p>
                </div>

                <div class="program-explore">
                  <a href="executive-mba" class="btn-card">
                    Explore More
                  </a>
                </div>

              </div>

            </div>

          </div>

        </div>

        <div class="swiper-pagination swiper-pg program-pagination"></div>

      </div>

    </div>

  </section>

  <!-- ── Section: MIT Advantage ── -->
  <section class="mit-advantage-section">
    <div class="container">
      <div class="mit-adv-label section-heading">MIT <span class="mit-adv-mit">Advantage</span></div>
      <div class="mit-adv-layout">

        <div class="mit-adv-left">
          <h2 class="mit-adv-heading">From Textbooks to<br>AI Thinking</h2>
        </div>

        <div class="mit-adv-right">
          <div class="mit-adv-video-card">
            <div class="mit-adv-thumb-wrap" id="mitAdvThumbWrap" data-yt-id="hTOwfKnCROA" role="button" tabindex="0" aria-label="Play MITSDE Unique Offerings video">
              <!-- <img src="assets-new/images/mit-advantage.png" alt="MITSDE Unique Offerings" class="mit-adv-thumb" /> -->
              <img src="https://img.youtube.com/vi/hTOwfKnCROA/maxresdefault.jpg"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/hTOwfKnCROA/hqdefault.jpg';"
                alt="MITSDE Unique Offerings" class="mit-adv-thumb" />
              <div class="mit-adv-play-btn">
                <svg viewBox="0 0 68 48" width="72" height="52">
                  <path
                    d="M66.52 7.74c-.78-2.93-2.49-5.41-5.42-6.19C55.79.01 34 0 34 0S12.21.01 6.9 1.55c-2.93.78-4.63 3.26-5.42 6.19C0 13.05 0 24 0 24s0 10.95 1.48 16.26c.78 2.93 2.49 5.41 5.42 6.19C12.21 47.99 34 48 34 48s21.79-.01 27.1-1.55c2.93-.78 4.64-3.26 5.42-6.19C68 34.95 68 24 68 24s0-10.95-1.48-16.26z"
                    fill="#ff0000" />
                  <path d="M45 24 27 14v20z" fill="#ffffff" />
                </svg>
              </div>
              <div class="mit-adv-caption">
                <span class="mit-cap-bold">MITSDE</span> Unique offerings (only available with MITSDE, Pune)
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="mit-adv-list">
        <p>Work alongside industry experts who are actively using AI to solve real business problems.</p>
        <p>Understand how decisions are made, how challenges are tackled, and how opportunities are identified in an
          AI-driven world.</p>
        <p><strong>Don't just learn what's happening.</strong></p>
        <p><strong>Learn how to operate with AI.</strong></p>
      </div>
      <a href="aboutMIT" class="mit-adv-btn">READ MORE</a>
    </div>
  </section>

  <!-- ── Section: Step Inside AI Learning Experience ── -->
  <section class="lms-section">
    <div class="container">

      <div class="lms-header">
        <h2 class="section-heading">Step Inside a AI Learning <span class="text-orange">Experience</span></h2>
        <p>See how engaging and practical your learning experience can be.</p>
      </div>

      <div class="lms-media-wrap">
        <img src="assets-new/images/laptop.png" alt="AI Learning Experience" class="lms-media-img" />
        <div class="lms-media-overlay"></div>
        <div class="lms-info-box">
          <span class="lms-info-orange">AI Powered</span>
          <div class="lms-info-title">Learning with LMS</div>
        </div>
        <p class="lms-tagline">Smarter learning. Faster growth.</p>
      </div>

    </div>
  </section>

  <!-- ── Section: Awards & Accolades ── -->

  <section class="awards-section py-5">

    <div class="container text-center">

      <h2 class="section-heading mb-5">
        <span>Awards</span> & Accolades
      </h2>

      <!-- Slider -->
      <div class="slider-wrapper position-relative">

        <!-- Party Popper GIF -->
        <!-- <img src="assets-new/images/awards-confetti.gif" class="confetti-gif" alt=""> -->

        <div class="swiper awardsSwiper">

          <div class="swiper-wrapper">

            <!-- Slide 1 -->
            <div class="swiper-slide" data-logo="assets-new/images/jktyre-logo.png"
              data-title="Making India Employable Award 2024" data-link="#">

              <img src="assets-new/images/award-employable.jpg" class="award-image" alt="">
            </div>

            <!-- Slide 2 -->
            <div class="swiper-slide" data-logo="assets-new/images/ET-logo.png" data-title="Education Excellence Award 2025"
              data-link="https://www.linkedin.com/feed/update/urn:li:activity:7341696387866107909">

              <img src="assets-new/images/award-excellence-box.jpg" class="award-image" alt="">
            </div>

            <!-- Slide 3 -->
            <div class="swiper-slide" data-logo="assets-new/images/emiza-logo.png" data-title="Digii100 Innovation Award 2024"
              data-link="https://www.linkedin.com/feed/update/urn:li:activity:7275025398197870592">

              <img src="assets-new/images/award-digii100.jpg" class="award-image" alt="">
            </div>

            <!-- Slide 1 -->
            <div class="swiper-slide" data-logo="assets-new/images/jktyre-logo.png"
              data-title="Making India Employable Award 2024" data-link="#">

              <img src="assets-new/images/award-employable.jpg" class="award-image" alt="">
            </div>

            <!-- Slide 2 -->
            <div class="swiper-slide" data-logo="assets-new/images/ET-logo.png" data-title="Education Excellence Award 2025"
              data-link="https://www.linkedin.com/feed/update/urn:li:activity:7341696387866107909">

              <img src="assets-new/images/award-excellence-box.jpg" class="award-image" alt="">
            </div>

            <!-- Slide 3 -->
            <div class="swiper-slide" data-logo="assets-new/images/emiza-logo.png" data-title="Digii100 Innovation Award 2024"
              data-link="https://www.linkedin.com/feed/update/urn:li:activity:7275025398197870592">

              <img src="assets-new/images/award-digii100.jpg" class="award-image" alt="">
            </div>

          </div>

        </div>

        <!-- Podium -->
        <img src="assets-new/images/awards-podium.png" class="podium" alt="">

      </div>

      <!-- Dynamic Content -->
      <div class="award-info mt-2">

        <!-- <img src="assets-new/images/logo2.png" id="awardLogo" class="award-logo mb-2"> -->

        <h4 id="awardTitle">
          Education Excellence Award 2025
        </h4>

      </div>

      <!-- Button -->
      <a href="#" id="awardBtn" class="view-btn mt-2">

        View Details

        <span class="btn-icon">
          <i class="fa-brands fa-linkedin-in"></i>
        </span>

      </a>

    </div>

  </section>

  <!-- Industry Updates Section -->

  <section class="industry-section py-5">

    <div class="container">

      <!-- Heading -->
      <h2 class="section-heading text-center mb-5">
        Industry <span class="sec-orange">Updates</span>
      </h2>

      <!-- Slider -->
      <div class="swiper industrySwiper">

        <div class="swiper-wrapper">

          <!-- Card -->
          <div class="swiper-slide">

            <div class="industry-card">

              <div class="industry-image-wrapper">

                <img src="assets-new/images/industry-1.jpg" alt="" class="industry-image">

                <!-- <span class="industry-badge">
                  Online Learning
                </span> -->

              </div>

              <div class="industry-content">

                <!-- <div class="sub-text">
                  15 Apr 2026
                  <span>|</span>
                  11 mins
                </div> -->

                <h3 class="card-title mt-3">
                  PGDM vs MBA: Make the Smart Switch
                </h3>

                <div class="program-explore">
                  <a href="knowledge-center/mba-vs-pgdm-which-one-is-better-for-your-career" class="btn-card">
                    Explore More
                  </a>
                </div>

              </div>

            </div>

          </div>

          <!-- Card -->
          <div class="swiper-slide">

            <div class="industry-card">

              <div class="industry-image-wrapper">

                <img src="assets-new/images/industry-2.jpg" alt="" class="industry-image">

                <!-- <span class="industry-badge">
                  Career
                </span> -->

              </div>

              <div class="industry-content">

                <!-- <div class="sub-text">
                  15 Apr 2026
                  <span>|</span>
                  11 mins
                </div> -->

                <h3 class="card-title mt-3">
                  PGDM for Career Switchers
                </h3>

                <div class="program-explore">
                  <a href="knowledge-center/pgdm-for-career-switchers" class="btn-card">
                    Explore More
                  </a>
                </div>

              </div>

            </div>

          </div>

          <!-- Card -->
          <div class="swiper-slide">

            <div class="industry-card">

              <div class="industry-image-wrapper">

                <img src="assets-new/images/industry-3.png" alt="" class="industry-image">

                <!-- <span class="industry-badge">
                  Artificial Intelligence
                </span> -->

              </div>

              <div class="industry-content">

                <!-- <div class="sub-text">
                  15 Apr 2026
                  <span>|</span>
                  11 mins
                </div> -->

                <h3 class="card-title mt-3">
                  Is PGDM a Good Option for Working Professionals?
                </h3>

                <div class="program-explore">
                  <a href="knowledge-center/pgdm-a-good-option-for-working-professionals" class="btn-card">
                    Explore More
                  </a>
                </div>

              </div>

            </div>

          </div>

          <!-- Card -->
          <div class="swiper-slide">

            <div class="industry-card">

              <div class="industry-image-wrapper">

                <img src="assets-new/images/industry-4.jpg" alt="" class="industry-image">

                <!-- <span class="industry-badge">
                  Artificial Intelligence
                </span> -->

              </div>

              <div class="industry-content">

                <!-- <div class="sub-text">
                  15 Apr 2026
                  <span>|</span>
                  11 mins
                </div> -->

                <h3 class="card-title mt-3">
                  Scope of PGDM in India
                </h3>

                <div class="program-explore">
                  <a href="knowledge-center/scope-of-pgdm-in-india" class="btn-card">
                    Explore More
                  </a>
                </div>

              </div>

            </div>

          </div>

        </div>

        <!-- Pagination -->
        <div class="swiper-pagination swiper-pg industry-pagination"></div>

      </div>

    </div>

  </section>

  <!-- ═══════════════════════════════════════════════
     SITE FOOTER
════════════════════════════════════════════════ -->
  <?php include "best-fit-finder.php" ?>
  <?php include "footer-new.php" ?>

  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


  <script>

    // MIT Advantage — click-to-play YouTube embed (loads iframe only on click)
    (function () {
      var wrap = document.getElementById('mitAdvThumbWrap');
      if (!wrap) return;
      function playVideo() {
        var ytId = wrap.dataset.ytId;
        wrap.classList.add('is-playing');
        wrap.innerHTML = '<iframe class="mit-adv-video-frame" src="https://www.youtube.com/embed/' + ytId + '?autoplay=1&rel=0" title="MITSDE Unique Offerings video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>';
      }
      wrap.addEventListener('click', playVideo);
      wrap.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); playVideo(); }
      });
    })();

    const swiper = new Swiper(".awardsSwiper", {
      loop: true,
      centeredSlides: true,
      slidesPerView: 3,
      spaceBetween: 15,
      speed: 800,

      autoplay: {
        delay: 3000,
        disableOnInteraction: false
      },

      breakpoints: {
        0: {
          slidesPerView: 2
        },
        768: {
          slidesPerView: 3
        }
      },

      on: {
        init: function () {
          updateAwardInfo(this);
        },

        slideChange: function () {
          updateAwardInfo(this);
        }
      }
    });

    function updateAwardInfo(swiper) {

      const activeSlide =
        swiper.slides[swiper.activeIndex];

      /*document.getElementById('awardLogo').src =
        activeSlide.dataset.logo;*/

      document.getElementById('awardTitle').innerText =
        activeSlide.dataset.title;

      document.getElementById('awardBtn').href =
        activeSlide.dataset.link;
    }

    const programSwiper = new Swiper(".programSwiper", {

      loop: true,

      speed: 800,

      spaceBetween: 20,

      autoplay: {
        delay: 3500,
        disableOnInteraction: false
      },

      pagination: {
        el: ".program-pagination",
        clickable: true
      },

      breakpoints: {

        0: {
          slidesPerView: 1
        },

        768: {
          slidesPerView: 3
        }
      }

    });

    // Learner ticker — auto-duplicate for seamless infinite scroll
    (function () {
      var track = document.querySelector('.learner-track');
      if (!track) return;
      track.innerHTML += track.innerHTML;
      track.addEventListener('mouseenter', function () { track.style.animationPlayState = 'paused'; });
      track.addEventListener('mouseleave', function () { track.style.animationPlayState = 'running'; });
    })();

    const industrySwiper = new Swiper(".industrySwiper", {

      loop: true,

      speed: 800,

      spaceBetween: 25,

      autoplay: {
        delay: 4000,
        disableOnInteraction: false
      },

      pagination: {
        el: ".industry-pagination",
        clickable: true
      },

      breakpoints: {

        0: {
          slidesPerView: 1
        },

        768: {
          slidesPerView: 2
        },

        1200: {
          slidesPerView: 3
        }

      }

    });

  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Counter animation (js-counter) — triggers once when element enters viewport
    (function () {
      function animateCounter(el) {
        var target   = parseFloat(el.dataset.count);
        var suffix   = el.dataset.suffix   || '';
        var decimals = parseInt(el.dataset.decimals || '0', 10);
        var duration = 2000;
        var start    = null;
        function step(ts) {
          if (!start) start = ts;
          var p   = Math.min((ts - start) / duration, 1);
          var val = target * p; // linear — feels natural for counters
          el.textContent = (decimals > 0 ? val.toFixed(decimals) : Math.round(val)) + suffix;
          if (p < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      }
      var obs = new IntersectionObserver(function (entries, o) {
        entries.forEach(function (e) {
          if (e.isIntersecting) { animateCounter(e.target); o.unobserve(e.target); }
        });
      }, { threshold: 0.5 });
      document.querySelectorAll('.js-counter').forEach(function (el) { obs.observe(el); });
    }());
  </script>
</body>

</html>