 <?php session_start(); ?>
 <!DOCTYPE html>
 <html lang="en">

 <head>
   <meta charset="utf-8">
   <meta content="width=device-width, initial-scale=1.0" name="viewport">
   <title>Aksh Wedding</title>
   <meta name="description" content="">
   <meta name="keywords" content="">

   <!-- Favicons -->
   <link href="assets/img/favicon.ico" rel="icon">
   <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

   <!-- Fonts -->
   <link href="https://fonts.googleapis.com" rel="preconnect">
   <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
   <link
     href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
     rel="stylesheet">

   <link href="https://fonts.googleapis.com/css?family=Sacramento" rel="stylesheet">

   <!-- Vendor CSS Files -->
   <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
   <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
   <link href="assets/vendor/aos/aos.css" rel="stylesheet">
   <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
   <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

   <!-- Main CSS File -->
   <link href="assets/css/main.css" rel="stylesheet">

   <!-- =======================================================
  * Template Name: KnightOne
  * Template URL: https://bootstrapmade.com/knight-simple-one-page-bootstrap-template/
  * Updated: Oct 16 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
 </head>

 <!-- NAVBAR START -->

 <body class="index-page">
   <header id="header" class="header d-flex align-items-center fixed-top">
     <div class="container position-relative d-flex align-items-center justify-content-between">

       <a href="index.php" class="logo d-flex align-items-center me-auto me-xl-0">
         <h1 class="sitename pt-2 p-2" id="fh5co-logo">Akshvi</h1>
         <!-- <img src="assets/img/Gallary/logo.png" class="sitename" id="fh5co-logo" alt=""> -->
       </a>

       <nav id="navmenu" class="navmenu">
         <ul>
           <!-- <li><a href="#hero" class="active">Home</a></li> -->
           <li><a href="#hero" id="homeLink" class="active">Home</a></li>
           <li><a href="#about">About</a></li>
           <li><a href="#story">Story</a></li>
           <li><a href="#timeline">Timeline</a></li>
           <!-- <li><a href="#gallary">Gallary</a></li> -->
           <li><a href="Gallary.html">Gallary</a></li>
           <!-- <li><a href="blog.html">Blog</a></li> -->
           <!-- <li class="dropdown"><a href="#"><span>Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#">Dropdown 1</a></li>
              <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i
                    class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                  <li><a href="#">Deep Dropdown 1</a></li>
                  <li><a href="#">Deep Dropdown 2</a></li>
                  <li><a href="#">Deep Dropdown 3</a></li>
                  <li><a href="#">Deep Dropdown 4</a></li>
                  <li><a href="#">Deep Dropdown 5</a></li>
                </ul>
              </li>
              <li><a href="#">Dropdown 2</a></li>
              <li><a href="#">Dropdown 3</a></li>
              <li><a href="#">Dropdown 4</a></li>
            </ul>
          </li> -->

           <li><a href="#contact">Contact</a></li>
         </ul>
         <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
       </nav>

       <a class="cta-btn bn13 fw-bold" href="#about">Get Started</a>

     </div>
   </header>
   <!-- NAVBAR END -->
   <!-- <div class="container d-flex flex-column align-items-center text-center">
        <h2 data-aos="fade-up" data-aos-delay="100">Akash & Janvi</h2>
        <p data-aos="fade-up" data-aos-delay="200">We Are Getting Married</p>
        <div data-aos="fade-up" data-aos-delay="300">
          <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="glightbox pulsating-play-btn"></a>
        </div>
      </div> -->

   <main class="main">
     <!-- Hero Section Start -->
     <!-- ✅ HERO SECTION WITH CAROUSEL BACKGROUND -->
     <section id="hero" class="position-relative text-center text-white overflow-hidden" style="height: 100vh;">

       <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000"
         style="position:absolute; top:0; left:0; width:100%; height:100%; z-index:0;">
         <div class="carousel-inner">
           <div class="carousel-item active">
             <img src="assets/img/Gallary/img2.jpg" class="d-block w-100" alt="Slide 1"
               style="height:100vh; object-fit:cover;">
           </div>
           <div class="carousel-item">
             <img src="assets/img/home.jpg" class="d-block w-100" alt="Slide 2" style="height:100vh; object-fit:cover;">
           </div>
           <div class="carousel-item">
             <img src="assets/img/home1.jpg" class="d-block w-100" alt="Slide 3" style="height:100vh; object-fit:cover;">
           </div>
         </div>
       </div>

       <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0, 0, 0, 0.7); z-index:1;"></div>

       <div class="container h-100 d-flex flex-column justify-content-center align-items-center position-relative"
         style="z-index:2;">
         <h1 class="display-3 fw-bold mb-3" data-aos="fade-up"
           style="font-family: Sacramento, Arial, serif; color: #fff5f5;">Akash &amp; Janvi</h1>
         <p class="lead mb-4" data-aos="fade-up" data-aos-delay="100">We Are Getting Married</p>
         <div class="simply-countdown simply-countdown-one mb-4" data-aos="fade-up" data-aos-delay="200"></div>
         <a href="https://calendar.google.com/calendar/embed?src=6d66dd29949ece6847bd17afb3348ec071e1949665ae79cd44a2b166a26c1d6d%40group.calendar.google.com&ctz=Asia%2FKolkata"
           target="_blank">
           <button class="btn btn-outline-success bn53">Save the Date</button>
         </a>
       </div>
     </section>

     <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

     <script>
       let confettiShown = false;
       const hero = document.querySelector("#hero");
       const homeLink = document.querySelector("#homeLink");

       // Observe when hero section enters the viewport
       const obser = new IntersectionObserver((entries) => {
         entries.forEach(entry => {
           if (entry.isIntersecting && !confettiShown) {
             confettiShown = true;
             setTimeout(() => {
               launchConfetti();
             }, 0); // Wait 5 seconds after hero is visible
           }
         });
       });

       obser.observe(hero);

       // Trigger confetti when Home link is clicked
       homeLink.addEventListener("click", (e) => {
         e.preventDefault(); // Prevent instant jump
         document.querySelector("#hero").scrollIntoView({
           behavior: "smooth"
         });

         // Wait 1 second after scroll before confetti
         setTimeout(() => {
           launchConfetti();
         }, 1000);
       });

       // Confetti launch function
       function launchConfetti() {
         const duration = 2000;
         const end = Date.now() + duration;

         (function frame() {
           confetti({
             particleCount: 8,
             spread: 100,
             origin: {
               x: 0.5,
               y: 0.5
             },
             colors: ['#FFC107', '#FF4081', '#4CAF50', '#03A9F4']
           });
           if (Date.now() < end) requestAnimationFrame(frame);
         })();
       }
     </script>
     <!-- /Hero Section END -->


     <!-- About Section -->
     <section id="about" class="about section">
       <div class="container section-title" data-aos="fade-up">
         <h2>About</h2>
         <!-- <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p> -->
       </div>
       <section id="fh5co-couple" class="mb-5 py-1 bg-light">
         <div class="container text-center">

           <!-- ================== ABOUT SECTION ================== -->
           <section id="about" class="about-section py-3 position-relative">
             <div class="container text-center position-relative headalignf p-4" data-aos="fade-up">

               <h2 class="fw-bold display-5 mb-4 text-gradient">💍 About Our Journey 💍</h2>
               <p class="lead text-muted mb-5">
                 Two hearts, one story — a beautiful journey from friendship to forever.
                 We invite you to celebrate our love, laughter, and the bond that brought us together.
               </p>

               <div class="row justify-content-center align-items-center g-4">
                 <!-- About Couple Image -->
                 <div class="col-md-5" data-aos="zoom-in">
                   <div class="about-img-box shadow-lg">
                     <img src="assets/img/home.jpg" alt="Couple" class="img-fluid rounded-4">
                   </div>
                 </div>

                 <!-- About Text -->
                 <div class="col-md-6 text-start" data-aos="fade-left">
                   <h3 class="fw-bold mb-3">A Love Story Written in the Stars ✨</h3>
                   <p class="text-muted">
                     It all began with a smile and a shared dream. From small moments to big milestones,
                     our story grew beautifully with love, trust, and endless memories.
                     As we step into a new chapter together, we’re grateful for the blessings of family,
                     friends, and the magic that binds our hearts.
                   </p>
                   <p class="text-muted">
                     With every sunrise, our bond deepens — and we can’t wait to celebrate this
                     once-in-a-lifetime moment with you.
                   </p>
                 </div>
               </div>
             </div>
           </section>
           <!-- ================== COUPLE SECTION ================== -->

           <!-- <style>
            #couple {
              background-color: #000;
              display: grid;
              place-items: center;
              position: relative;
              overflow: hidden;
            }

            #couple #confe {
              font-size: 8em;
              transform: rotate(-90deg);
            }
          </style> -->
           <!-- <section class="couple-section py-5 position-relative rounded-4" id="couple">
            <img src="assets/img/Gallary/shape2.png" alt="Decorative Frame" class="shape-frame">

            <div class="container text-center position-relative">
              <div class="col-md-12 text-center fh5co-heading animate-box" data-aos="fade-up">
                <h2>Hello!</h2>
                <h3>February 19th, 2026 Maharashtra, India</h3>
                <p>We invite you to celebrate our special day filled with love, laughter, and togetherness.</p>
              </div>

              <div class="row justify-content-center align-items-center g-5">
                <div class="col-md-4" data-aos="fade-right">
                  <div class="interactive-card">
                    <div class="img-box">
                      <img src="assets/img/home.jpg" alt="Groom" class="img-fluid">
                      <div class="info-box">
                        <h3 class="fw-bold text-white mb-1">Mr. Akash Pradeep Sonawane</h3>
                        <p class="small mb-2">B.E. Computer (Software Engineer)</p>
                        <p class="text-light small">
                          Son of Mr. Pradip Suresh Sonawane and Mrs. Vandana Pradip Sonawane.
                          Ready to begin a beautiful new journey of love and companionship through the sacred bond of
                          marriage — a journey filled with togetherness, joy, and lifelong happiness.
                        </p>
                      </div>

                    </div>
                  </div>
                </div>
                <div class="col-md-1 d-none d-md-block">
                  <div class="heart-center">
                    <img src="assets/img/Gallary/heartt.png" class="img-fluid" height="50px" width="50px" alt="">
                  </div>
                </div>
                <div class="col-md-4" data-aos="fade-left">
                  <div class="interactive-card">
                    <div class="img-box">
                      <img src="assets/img/home.jpg" alt="Bride" class="img-fluid">
                      <div class="info-box">
                        <h3 class="fw-bold text-white mb-1">Miss Janhavi Nandkishor Nikam</h3>
                        <p class="small mb-2">(B.E Computer)</p>
                        <p class="text-light small">
                          Daughter of Mr. Nandkishor Lotan Nikum and Mrs. Sunita Nikum.
                          A cheerful and graceful soul whose smile brings warmth and joy to every heart she meets.
                          Ready to embrace a new chapter of love, togetherness, and lifelong happiness through the
                          sacred bond of marriage with Akash.
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section> -->
         </div>

         <section class="container py-5 rounded-3" style="background-color: #d9f7ffff;" id="couple" data-aos="fade-up"
           data-aos-delay="100">
           <div class="text-center mb-2">
             <div class="container text-center position-relative">
               <div class="col-md-12 text-center fh5co-heading animate-box" data-aos="fade-up" data-aos-delay="200">
                 <h2 class="fw-bold" style="font-family: 'Sacramento', cursive; color: #e91e63;">Hello!</h2>
                 <h6 class="text-uppercase text-muted mb-2 fw-bold">💖 About The Couple 💖</h6>
                 <p class="text-secondary mx-auto" style="max-width: 700px;">
                   We invite you to celebrate our special day filled with love, laughter, and togetherness.
                 </p>
               </div>
             </div>

             <div class="row align-items-center justify-content-center mt-3 mb-5 g-4">
               <!-- <div class="col-md-5 text-center" data-aos="fade-up" data-aos-delay="300">
                 <div class="corner-border-2">
                   <img src="./assets/img/Gallary/hero.webp" alt="Bride" class="framed-img">
                 </div>
               </div> -->
               <!-- <style>
                 .corner-border-2 {
                   position: relative;
                   display: inline-block;
                   overflow: hidden;
                   border-radius: 20px;
                   transition: transform 0.4s ease, box-shadow 0.4s ease;
                 }

                 /* ====== Image Styling ====== */
                 .framed-img {
                   width: 100%;
                   height: 350px;
                   object-fit: cover;
                   border-radius: 20px;
                   transition: transform 0.6s ease, filter 0.5s ease;
                 }

                 /* ====== 2 Corner Borders ====== */
                 .corner-border-2::before,
                 .corner-border-2::after {
                   content: "";
                   position: absolute;
                   width: 70px;
                   height: 70px;
                   border: 3px solid #ff4ec4;
                   transition: all 0.5s ease;
                 }

                 /* Top-left corner */
                 .corner-border-2::before {
                   top: 12px;
                   left: 12px;
                   border-right: none;
                   border-bottom: none;
                 }

                 /* Bottom-right corner */
                 .corner-border-2::after {
                   bottom: 12px;
                   right: 12px;
                   border-left: none;
                   border-top: none;
                 }

                 /* ====== Hover Effects ====== */
                 .corner-border-2:hover {
                   transform: translateY(-10px);
                   box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
                 }

                 .corner-border-2:hover .framed-img {
                   transform: scale(1.05);
                   filter: brightness(1.1) saturate(1.1);
                 }

                 .corner-border-2:hover::before,
                 .corner-border-2:hover::after {
                   width: 70px;
                   height: 70px;
                   border-color: #ff80ab;
                 }
               </style> -->


               <div class="col-md-5 text-center" data-aos="fade-up" data-aos-delay="300">
                 <div class="corner-border-2">
                   <img src="./assets/img/Gallary/hero.webp" alt="Bride" class="img-fluid framed-img" style="box-shadow: rgba(0, 0, 0, 0.19) 0px 10px 20px, rgba(0, 0, 0, 0.23) 0px 6px 6px;">
                 </div>
               </div>
               <style>
                 .corner-border-2 {
                   position: relative;
                   display: inline-block;
                   padding: 10px;
                   max-width: 100%;
                   box-sizing: border-box;
                 }

                 .corner-border-2::before {
                   content: "";
                   position: absolute;
                   top: 30px;
                   left: -10px;
                   width: calc(95% - 5px);
                   height: calc(95% - 5px);
                   border: 3px solid #532a7f;
                   /* border-radius: 10px; */
                   z-index: 0;
                   transition: all 0.3s ease;
                 }

                 .framed-img {
                   position: relative;
                   width: 100%;
                   height: auto;
                   max-height: 350px;
                   /* border-radius: 10px; */
                   object-fit: cover;
                   box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
                   z-index: 1;
                 }

                 .corner-border-2:hover::before {
                   top: -12px;
                   left: -12px;
                   border-color: #7b3fbf;
                 }

                 /* 🔹 Responsive fix for small screens */
                 @media (max-width: 768px) {
                   .corner-border-2::before {
                     top: 30px;
                     left: -10px;
                     border-width: 2px;
                   }

                   .framed-img {
                     max-height: 250px;
                   }
                 }
               </style>
               <div class="col-md-5 text-center" data-aos="fade-up" data-aos-delay="350">
                 <h3 class="fw-bold mb-2" style="font-family: 'Sacramento', cursive; color: #e91e63;">
                   ✨ Akash Pradip Sonavane
                 </h3>

                 <p class="text-secondary mx-auto"
                   style="max-width: 400px; line-height: 1.6; letter-spacing: 0.5px; font-size: 0.95rem;">
                   <span class="small mb-1 fw-bold d-block">B.E. Computer (Software Engineer)</span>
                   Son of Mr. Pradip Suresh Sonawane and Mrs. Vandana Pradip Sonawane. <br>
                   Ready to embark on a beautiful new journey of love and companionship through the sacred bond of
                   marriage —
                   a journey filled with togetherness, joy, and lifelong happiness.
                 </p>
               </div>
             </div>

             <div class="d-block d-md-none text-center mb-4">
               <img src="./assets/img/Gallary/hand.png" alt="Heart" class="img-fluid"
                 style="max-width: 100px; font-size: 5rem;">
             </div>

             <div class="row align-items-center mt-5 justify-content-center flex-md-row-reverse g-4">
               <div class="col-md-5 text-center" data-aos="fade-up" data-aos-delay="400">
                 <div class="corner-border-2">
                   <img src="./assets/img/janvi (1).jpg" alt="Groom" class="img-fluid framed-img" style="box-shadow: rgba(0, 0, 0, 0.19) 0px 10px 20px, rgba(0, 0, 0, 0.23) 0px 6px 6px; max-height: 300px;">
                 </div>
               </div>
               <div class="col-md-5 text-center" data-aos="fade-up" data-aos-delay="450">
                 <h3 class="fw-bold mb-2" style="font-family: 'Sacramento', cursive; color: #e91e63;">
                   💫 Janvi Nandkishor Nikum
                 </h3>
                 <p class="small mb-1 fw-bold">(B.E. Computer)</p>
                 <p class="text-secondary mx-auto"
                   style="max-width: 400px; line-height: 1.6; letter-spacing: 0.5px; font-size: 0.95rem;">
                   Daughter of Mr. Nandkishor Lotan Nikum and Mrs. Sunita Nandkishor Nikum. <br>
                   A cheerful and graceful soul whose smile brings warmth and joy to every heart she touches.
                   Ready to embrace a beautiful new chapter of love, togetherness, and lifelong happiness
                   through the sacred bond of marriage with Akash.
                 </p>
               </div>

             </div>
             <div class="text-center mt-5">
               <span class="fs-3">💞</span>
             </div>
         </section>

         <script>
           document.addEventListener("DOMContentLoaded", () => {
             const coupleSection = document.getElementById("couple");
             if (!coupleSection) return; // safety check if element doesn't exist

             let confettiTriggered = false;

             function runConfettiOnce() {
               if (confettiTriggered) return;
               confettiTriggered = true;

               const duration = 2000; // 2 seconds
               const end = Date.now() + duration;

               (function frame() {
                 // Left side confetti
                 confetti({
                   particleCount: 5,
                   angle: 60,
                   spread: 60,
                   origin: {
                     x: 0,
                     y: 0.6
                   },
                 });
                 // Right side confetti
                 confetti({
                   particleCount: 5,
                   angle: 120,
                   spread: 60,
                   origin: {
                     x: 1,
                     y: 0.6
                   },
                 });

                 if (Date.now() < end) {
                   requestAnimationFrame(frame);
                 }
               })();
             }

             // 🔍 Trigger when the section is visible on screen
             const observer = new IntersectionObserver(
               (entries) => {
                 entries.forEach((entry) => {
                   if (entry.isIntersecting && !confettiTriggered) {
                     runConfettiOnce();
                     observer.disconnect(); // Stop observing after one trigger
                   }
                 });
               }, {
                 threshold: 0.3
               } // Trigger when 30% of section is visible
             );

             observer.observe(coupleSection);

             // 📱 Fallback for small screens (if already visible on load)
             window.addEventListener("load", () => {
               const rect = coupleSection.getBoundingClientRect();
               if (
                 rect.top >= 0 &&
                 rect.bottom <= window.innerHeight &&
                 !confettiTriggered
               ) {
                 runConfettiOnce();
               }
             });
           });
         </script>
         <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

       </section>
     </section>
     <!-- /About Section -->





     <!-- Story Relationshinp Section -->
     <section id="story" class="services section">
       <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />

       <div id="fh5co-couple-story">
         <div class="container section-title" data-aos="fade-up">
           <h2>Our Story</h2>
         </div>
         <div class="container">
           <div class="row" data-aos="fade-up">
             <div class="col-md-12 text-center fh5co-heading">
               <span>We Love Each Other ❤️</span>
               <h2 class="fw-bold" style="font-family: 'Sacramento', cursive; color: #e91e63;">Our Story</h2>
               <p style="font-size: 1.1rem; line-height: 1.6; max-width: 600px; margin: auto;">
                 🌸 Two hearts, one journey,
                 💫 Love, laughter, and memories.<br>
               </p>
             </div>
           </div>
           <div class="row">
             <div class="col-md-12">
               <ul class="timeline">
                 <li data-aos="fade-right" data-aos-duration="1000">
                   <div class="timeline-badge" style="background-image:url(assets/img/Gallary/img4.jpg);"></div>
                   <div class="timeline-panel modern">
                     <div class="timeline-heading">
                       <h3 class="timeline-title">First We Meet ❤️</h3>
                       <span class="date">December 25, 2015</span>
                     </div>
                     <div class="timeline-body">
                       <p>It all started on a magical winter day ❄️, when two paths crossed unexpectedly.</p>
                       <button class="read-more" data-message="More magical memories from that day... 🌸">Read
                         More</button>
                     </div>
                   </div>
                 </li>

                 <!-- Step 2 -->
                 <li class="timeline-inverted" data-aos="fade-left" data-aos-duration="1000">
                   <div class="timeline-badge" style="background-image:url(assets/img/home1.jpg);"></div>
                   <div class="timeline-panel modern">
                     <div class="timeline-heading">
                       <h3 class="timeline-title">Our First Date 🌹</h3>
                       <span class="date">December 28, 2015</span>
                     </div>
                     <div class="timeline-body">
                       <p>We shared our first laughter over coffee ☕ and felt that spark ✨.</p>
                       <button class="read-more" data-message="More lovely memories from our first date... 🌸">Read
                         More</button>
                     </div>
                   </div>
                 </li>

                 <!-- Step 3 -->
                 <li data-aos="fade-right" data-aos-duration="1000">
                   <div class="timeline-badge" style="background-image:url(assets/img/home.jpg);"></div>
                   <div class="timeline-panel modern">
                     <div class="timeline-heading">
                       <h3 class="timeline-title">In A Relationship 💑</h3>
                       <span class="date">January 1, 2016</span>
                     </div>
                     <div class="timeline-body">
                       <p>Our journey officially began 💕! We spent days sharing dreams, laughter, and creating memories
                         together. Every moment felt magical ✨ and every day brought us closer. 🌸</p>
                       <button class="read-more"
                         data-message="More beautiful memories from when we started our relationship... 💖">Read
                         More</button>
                     </div>
                   </div>
                   <script>
                     document.querySelectorAll('.read-more').forEach(btn => {
                       btn.addEventListener('click', () => {
                         // Show only the message specific to this button
                         alert(btn.dataset.message);
                       });
                     });
                   </script>
                 </li>
               </ul>
             </div>
           </div>
         </div>
       </div>
     </section><!-- /Services Section -->




     <!-- Call To Action Section -->
     <section id="call-to-action" class="call-to-action section dark-background">
       <img src="assets/img/home1.jpg" alt="">
       <div class="container">
         <div class="row" data-aos="zoom-in" data-aos-delay="100">
           <div class="col-xl-9 text-center text-xl-start">
             <h3 class="">Join Our Celebration 💍</h3>
             <p>We can’t wait to celebrate our special day with you!
               Kindly Join Our Celebration and let us know if you’ll be joining us in person or in spirit.</p>
           </div>
           <div class="col-xl-3 cta-btn-container text-center">
             <a class="bn13 btn btn-success rounded-4 fw-bold" href="#rsvpform">Join the Events</a>
           </div>
         </div>
       </div>
     </section>
     <!-- /Call To Action Section -->
     <br>
     <br>




     <!-- Timeline Section -->
     <link rel="stylesheet"
       href="https://unpkg.com/bs-brain@2.0.4/tutorials/timelines/timeline-4/assets/css/timeline-4.css">
     <!-- Timeline 4 - Bootstrap Brain Component -->
     <section id="timeline" class="bsb-timeline-4 bg-light py-3 py-md-5 py-xl-8">
       <div class="container">

         <div class="container">
           <div class="row mb-5 text-center" data-aos="fade-up">
             <div class="col-md-12">
               <h2 class="" style="font-weight: bolder;">Wedding Timeline</h2>
               <p>Celebrate every beautiful moment with us. Here’s our special wedding journey.</p>
             </div>
           </div>
         </div>

         <div class="row justify-content-center">
           <div class="col-10 col-md-12 col-xl-10 col-xxl-9">
             <ul class="timeline">
               <li class="timeline-item left" data-aos="fade-up">
                 <div class="timeline-body">
                   <div class="timeline-meta">
                     <img src="assets/img/Gallary/mariage.png" alt="Dummy Image">
                     <div
                       class="d-inline-flex flex-column px-2 py-1 text-success-emphasis bg-success-subtle border border-success-subtle rounded-2 text-md-end">
                       <span>Sheduled on 19 Feb 2026</span>
                     </div>
                   </div>
                   <div class="timeline-content timeline-indicator">
                     <div class="card border-0 shadow">
                       <div class="card-body p-xl-4 bg-light bg-opacity-10 rounded-4 shadow-lg">
                         <h2 class="card-title mb-1 text-uppercase fw-bold">
                           <h4 class="fw-bold">Marriage Ceremony</h4>
                         </h2>
                         <h6 class="card-subtitle text-secondary mb-4 fst-italic">
                           <i class="bi bi-stars me-1 text-warning"></i>With Love and Blessings
                         </h6>
                         <p class="card-text mx-auto" style="max-width: 550px; line-height: 1.4;">
                           We joyfully invite you to celebrate the sacred bond of marriage.
                           Nikam</strong>.<br>
                           Join us as we begin this beautiful journey of love, togetherness, and lifelong happiness.
                         </p>

                         <hr class="text-dark my-1 mx-auto" style="width: 60%; opacity: 0.3;">

                         <div id="wedding-details"
                           class="text-start d-inline-block bg-white text-dark rounded-4 p-3 shadow-sm"
                           style="min-width: 320px;">
                           <p class="card-text mb-1">
                             <i class="bi bi-calendar-event-fill text-primary me-2"></i>
                             <strong>Date:</strong> 19<sup>th</sup> February 2026 (Thursday)
                           </p>
                           <p class="card-text mb-2">
                             <i class="bi bi-clock-fill text-success me-2"></i>
                             <strong>Time:</strong> 12:45 PM
                           </p>
                           <p class="card-text mb-0">
                             <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                             <strong>Venue:</strong> Manmira Multi-Purpose Hall,<br>
                             Virdel Road, Shindkheda, Dist. Dhule – 425406
                           </p>
                           <div class="mt-3">
                             <!-- Button to open full Google Maps -->
                             <a href="https://www.google.com/maps?q=Manmeera+Mangal+Karyalay,+Virdel+Road,+Shindkheda,+Dhule+425406"
                               target="_blank"
                               class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm mt-2 d-inline-flex align-items-center">
                               <i class="bi bi-map-fill me-2"></i> Open in Maps
                             </a>
                           </div>
                         </div>
                       </div>
                       <style>
                         /* Default styling */
                         #wedding-details {
                           display: inline-block;
                           width: auto;
                           min-width: 320px;
                           /* original */
                           max-width: 420px;
                           margin: 0 auto;
                         }

                         /* Tablets and small screens */
                         @media (max-width: 768px) {
                           #wedding-details {
                             display: block !important;
                             /* force block layout */
                             width: 90% !important;
                             min-width: unset !important;
                             /* remove inline min-width */
                             padding: 1rem !important;
                           }
                         }

                         /* Mobile phones (≤400px) */
                         @media (max-width: 400px) {
                           #wedding-details {
                             display: block !important;
                             width: 95% !important;
                             /* almost full width */
                             min-width: unset !important;
                             /* remove inline min-width */
                             padding: 0.8rem 1rem !important;
                           }

                           #wedding-details p {
                             font-size: 0.9rem !important;
                             line-height: 1.5rem !important;
                           }

                           #wedding-details i {
                             font-size: 1rem !important;
                           }
                         }
                       </style>
                     </div>
                   </div>
                 </div>
               </li>

               <style>

               </style>

               <li class="timeline-item right" data-aos="fade-up">
                 <div class="timeline-body">
                   <div class="timeline-meta">
                     <img src="assets/img/Gallary/haldi.jpg" alt="Dummy Image">
                     <div
                       class="d-inline-flex flex-column px-2 py-1 text-success-emphasis bg-success-subtle border border-success-subtle rounded-2 text-md-start">
                       <span>Sheduled on 18 Feb 2026</span>
                     </div>
                   </div>
                   <div class="timeline-content timeline-indicator">
                     <div class="card border-0 shadow">
                       <div class="card-body p-xl-4">
                         <h2 class="card-title mb-1 text-uppercase fw-bold">
                           <h4 class="fw-bold">Haldi Ceremony</h4>
                         </h2>
                         <h6 class="card-subtitle text-secondary mb-4 fst-italic">
                           <i class="bi bi-stars me-1 text-warning"></i>Golden moments, endless memories 💛
                         </h6>
                         <p class="card-text mx-auto" style="max-width: 550px; line-height: 1.4; margin-top: 1rem;">
                           We joyfully invite you to join the <strong>Haldi Ceremony.</strong>
                           Come and bless the couple as we celebrate this colorful and joyful pre-wedding
                           tradition,<br>
                           filled with love, laughter, and vibrant memories.
                         </p>
                         <hr class="text-dark my-2 mx-auto" style="width: 60%; opacity: 0.3;">

                         <!-- Wedding Details -->
                         <div id="wedding-details"
                           class="text-start d-inline-block bg-white text-dark rounded-4 p-3 shadow-sm"
                           style="min-width: 320px;">
                           <p class="card-text mb-1">
                             <i class="bi bi-calendar-event-fill text-primary me-2"></i>
                             <strong>Date:</strong> 19<sup>th</sup> February 2026 (Thursday)
                           </p>
                           <p class="card-text mb-2">
                             <i class="bi bi-clock-fill text-success me-2"></i>
                             <strong>Time:</strong> 12:45 PM
                           </p>
                           <p class="card-text mb-0">
                             <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                             <strong>Venue:</strong> Manmira Multi-Purpose Hall,<br>
                             Virdel Road, Shindkheda, Dist. Dhule – 425406
                           </p>
                           <div class="mt-3">
                             <!-- Button to open full Google Maps -->
                             <a href="https://www.google.com/maps?q=Manmeera+Mangal+Karyalay,+Virdel+Road,+Shindkheda,+Dhule+425406"
                               target="_blank"
                               class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm mt-2 d-inline-flex align-items-center">
                               <i class="bi bi-map-fill me-2"></i> Open in Maps
                             </a>
                           </div>
                         </div>
                       </div>
                     </div>
                   </div>
                 </div>
               </li>


               <li class="timeline-item left" data-aos="fade-up">
                 <div class="timeline-body">
                   <div class="timeline-meta">
                     <img src="assets/img/Gallary/ring.jpg" alt="Dummy Image">
                     <div
                       class="d-inline-flex flex-column px-2 py-1 text-success-emphasis bg-success-subtle border border-success-subtle rounded-2 text-md-end">
                       <span>Sheduled on 18 Feb 2026</span>
                     </div>
                   </div>
                   <div class="timeline-content timeline-indicator">
                     <div class="card border-0 shadow">
                       <div class="card-body p-xl-4 bg-light bg-opacity-10 rounded-4 shadow-lg">
                         <h2 class="card-title mb-1 text-uppercase fw-bold">
                           <h4 class="fw-bold">Engagement Ceremony</h4>
                         </h2>
                         <h6 class="card-subtitle text-secondary mb-4 fst-italic">
                           <i class="bi bi-stars me-1 text-warning"></i>Forever blessed, forever in love 💞🌹
                         </h6>
                         <p class="card-text mx-auto" style="max-width: 550px; line-height: 1.4;">
                           We are delighted to invite you to the <strong>Engagement Ceremony</strong>
                           Join us as they begin their journey of love and togetherness.<br>
                           Your presence will make this moment truly special.
                         </p>
                         <hr class="text-dark my-1 mx-auto" style="width: 60%; opacity: 0.3;">

                         <div id="wedding-details"
                           class="text-start d-inline-block bg-white text-dark rounded-4 p-3 shadow-sm"
                           style="min-width: 320px;">
                           <p class="card-text mb-1">
                             <i class="bi bi-calendar-event-fill text-primary me-2"></i>
                             <strong>Date:</strong> 18<sup>th</sup> February 2026 (Wednesday)
                           </p>
                           <p class="card-text mb-2">
                             <i class="bi bi-clock-fill text-success me-2"></i>
                             <strong>Time:</strong> 6:30 PM
                           </p>
                           <p class="card-text mb-0">
                             <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                             <strong>Venue:</strong> At Post Chilane Tal. Shindkheda, Dist. Dhule – 425406
                           </p>

                           <div class="mt-3">
                             <!-- Button to open full Google Maps -->
                             <a href="https://www.google.com/maps?q=Manmeera+Mangal+Karyalay,+Virdel+Road,+Shindkheda,+Dhule+425406"
                               target="_blank"
                               class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm mt-2 d-inline-flex align-items-center">
                               <i class="bi bi-map-fill me-2"></i> Open in Maps
                             </a>
                           </div>
                         </div>
                       </div>
                     </div>
                   </div>
                 </div>
               </li>

               <li class="timeline-item right" data-aos="fade-up">
                 <div class="timeline-body">
                   <div class="timeline-meta">
                     <img src="assets/img/Gallary/menadi.jpg" alt="Dummy Image">
                     <div
                       class="d-inline-flex flex-column px-2 py-1 text-success-emphasis bg-success-subtle border border-success-subtle rounded-2 text-md-start">
                       <span>Scheduled on 17 Feb 2026</span>
                     </div>
                   </div>

                   <div class="timeline-content timeline-indicator">
                     <div class="card border-0 shadow">
                       <div class="card-body p-xl-4">
                         <h2 class="card-title mb-1 text-uppercase fw-bold">
                           <h4 class="fw-bold">Mehandi Ceremony</h4>
                         </h2>
                         <h6 class="card-subtitle text-secondary mb-4 fst-italic">
                           <i class="bi bi-stars me-1 text-warning"></i>Let the mehendi glow as bright as our love.
                         </h6>

                         <p class="card-text mx-auto" style="max-width: 550px; line-height: 1.4; margin-top: 1rem;">
                           We joyfully invite you to be part of the <strong>Mehandi Ceremony</strong>
                           Join us as we fill the day with the beautiful hues of love, laughter, and green-tinted
                           joy.<br>
                           Let’s celebrate this vibrant tradition with music, dance, and endless smiles!
                         </p>

                         <hr class="text-dark my-2 mx-auto" style="width: 60%; opacity: 0.3;">

                         <!-- Ceremony Details -->
                         <div id="wedding-details"
                           class="text-start d-inline-block bg-white text-dark rounded-4 p-3 shadow-sm"
                           style="min-width: 320px;">
                           <p class="card-text mb-1">
                             <i class="bi bi-calendar-event-fill text-primary me-2"></i>
                             <strong>Date:</strong> 17<sup>th</sup> February 2026 (Tuesday)
                           </p>
                           <p class="card-text mb-2">
                             <i class="bi bi-clock-fill text-success me-2"></i>
                             <strong>Time:</strong> 4:00 PM
                           </p>
                           <p class="card-text mb-2">
                             <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                             <strong>Venue:</strong> Manmira Multi-Purpose Hall,<br>
                             Virdel Road, Shindkheda, Dist. Dhule – 425406
                           </p>

                           <!-- 🗺️ Interactive Map Button -->
                           <div class="mt-3">
                             <!-- Button to open full Google Maps -->
                             <a href="https://www.google.com/maps?q=Manmeera+Mangal+Karyalay,+Virdel+Road,+Shindkheda,+Dhule+425406"
                               target="_blank"
                               class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm mt-2 d-inline-flex align-items-center">
                               <i class="bi bi-map-fill me-2"></i> Open in Maps
                             </a>
                           </div>


                         </div>
                       </div>
                     </div>
                   </div>
                 </div>
               </li>

               <style>
                 #wedding-details a.btn:hover {
                   box-shadow: 0 0 10px rgba(0, 123, 255, 0.4);
                   transform: translateY(-1px);
                   transition: all 0.2s ease-in-out;
                 }

                 /* Default styling (for tablets & desktops) */
                 #wedding-details .mt-3 a.btn {
                   font-size: 0.95rem;
                   padding: 0.4rem 1rem;
                 }

                 /* Center align the button on medium screens */
                 @media (max-width: 768px) {
                   #wedding-details .mt-3 {
                     text-align: center !important;
                   }

                   #wedding-details .mt-3 a.btn {
                     width: auto;
                     font-size: 0.9rem;
                     padding: 0.45rem 1.2rem;
                   }
                 }

                 /* 📱 For small mobile screens (≤400px) */
                 @media (max-width: 400px) {
                   #wedding-details .mt-3 {
                     text-align: center !important;
                     margin-top: 1rem !important;
                   }

                   #wedding-details .mt-3 a.btn {
                     display: inline-block;
                     width: 90%;
                     /* almost full width */
                     font-size: 17px;
                     padding: 10px 10px;
                     border-radius: 25px;
                   }

                   #wedding-details .mt-3 i {
                     font-size: 10px;
                     margin-right: 6px;
                   }
                 }


                 /* Right timeline item */
                 .timeline-item.right .timeline-meta::before {
                   left: auto;
                   right: -30px;
                   /* move circle to the right */
                 }

                 .timeline-item.right .timeline-meta img {
                   left: auto;
                   right: -25px;
                   /* center image in circle */
                 }

                 .timeline-item .timeline-meta {
                   position: relative;
                 }

                 .timeline-item .timeline-meta::before {
                   content: "";
                   display: block;
                   width: 60px;
                   /* circle size */
                   height: 60px;
                   border-radius: 50%;
                   background-color: #fff;
                   border: 2px solid #0288d1;
                   position: absolute;
                   top: 50%;
                   transform: translateY(-50%);
                   left: -30px;
                   /* adjust depending on layout */
                   z-index: 1;
                 }

                 .timeline-item .timeline-meta img {
                   width: 50px;
                   /* slightly smaller than circle */
                   height: 50px;
                   border-radius: 50%;
                   object-fit: cover;
                   position: absolute;
                   top: 50%;
                   left: -25px;
                   /* center in circle */
                   transform: translateY(-50%);
                   z-index: 2;
                 }

                 /* 1. Target the pseudo-element on the main timeline item */
                 .timeline-item::before,
                 .timeline-item::after {
                   /* Set content to none and hide it completely */
                   content: none !important;
                   display: none !important;
                 }

                 @media screen and (max-width: 400px) {

                   /* --- Shared Styles for All Items in Responsive View --- */
                   .timeline-item .timeline-meta::before {
                     content: "";
                     display: block;
                     width: 60px;
                     height: 60px;
                     border-radius: 50%;
                     background-color: #fff;
                     border: 2px solid #0288d1;
                     position: absolute;
                     top: 50%;
                     /* Corrected: Use translateY(-50%) for vertical centering */
                     transform: translateY(-50%);
                     /* The left position for the circle */
                     left: -30px;
                     z-index: 1;
                   }

                   .timeline-item .timeline-meta img {
                     width: 50px;
                     height: 50px;
                     border-radius: 50%;
                     object-fit: cover;
                     position: absolute;
                     top: 50%;
                     /* Corrected: Use translateY(-50%) for vertical centering */
                     transform: translateY(-50%);
                     /* The left position for the image */
                     left: -25px;
                     z-index: 2;
                   }

                   .timeline-item.right .timeline-meta::before {
                     left: -30px;
                     /* Force it to the left side */
                     right: auto;
                     /* Remove the desktop right position */
                   }

                   .timeline-item.right .timeline-meta img {
                     left: -25px;
                     /* Force it to the left side */
                     right: auto;
                     /* Remove the desktop right position */
                   }
                 }

                 @media (max-width: 575px) {

                   /* --- Shared Styles for All Items in Responsive View --- */
                   .timeline-item .timeline-meta::before {
                     content: "";
                     display: block;
                     width: 60px;
                     height: 60px;
                     border-radius: 50%;
                     background-color: #fff;
                     border: 2px solid #0288d1;
                     position: absolute;
                     top: 50%;
                     /* Corrected: Use translateY(-50%) for vertical centering */
                     transform: translateY(-50%);
                     /* The left position for the circle */
                     left: -30px;
                     z-index: 1;
                   }

                   .timeline-item .timeline-meta img {
                     width: 50px;
                     height: 50px;
                     border-radius: 50%;
                     object-fit: cover;
                     position: absolute;
                     top: 50%;
                     /* Corrected: Use translateY(-50%) for vertical centering */
                     transform: translateY(-50%);
                     /* The left position for the image */
                     left: -25px;
                     z-index: 2;
                   }

                   .timeline-item.right .timeline-meta::before {
                     left: -30px;
                     /* Force it to the left side */
                     right: auto;
                     /* Remove the desktop right position */
                   }

                   .timeline-item.right .timeline-meta img {
                     left: -25px;
                     /* Force it to the left side */
                     right: auto;
                     /* Remove the desktop right position */
                   }
                 }
               </style>



             </ul>

           </div>
         </div>
       </div>
     </section>
     <!-- Timeline End -->





     <!-- Stats Section -->
     <section id="stats" class="stats section dark-background">

       <img src="assets/img/home.jpg" alt="" data-aos="fade-in">

       <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">

         <div class="subheading">
           <h3>What we have achieved so far</h3>
           <p>Iusto et labore modi qui sapiente xpedita tempora et aut non ipsum consequatur illo.</p>
         </div>

         <div class="row gy-4">

           <div class="col-lg-3 col-md-6">
             <div class="stats-item text-center w-100 h-100">
               <span data-purecounter-start="0" data-purecounter-end="500" data-purecounter-duration="1"
                 class="purecounter"></span>
               <p>Extimated Guest</p>
             </div>
           </div><!-- End Stats Item -->

           <div class="col-lg-3 col-md-6">
             <div class="stats-item text-center w-100 h-100">
               <span data-purecounter-start="0" data-purecounter-end="200" data-purecounter-duration="1"
                 class="purecounter"></span>
               <p>We Catter</p>
             </div>
           </div><!-- End Stats Item -->

           <div class="col-lg-3 col-md-6">
             <div class="stats-item text-center w-100 h-100">
               <span data-purecounter-start="0" data-purecounter-end="7" data-purecounter-duration="1"
                 class="purecounter"></span>
               <p>Events Done</p>
             </div>
           </div><!-- End Stats Item -->

           <div class="col-lg-3 col-md-6">
             <div class="stats-item text-center w-100 h-100">
               <span data-purecounter-start="0" data-purecounter-end="312" data-purecounter-duration="1"
                 class="purecounter"></span>
               <p>Hours Spent</p>
             </div>
           </div><!-- End Stats Item -->

         </div>

       </div>

     </section><!-- /Stats Section -->



     <!-- Portfolio Section -->
     <!-- <section id="gallary" class="portfolio section">
       <div class="container section-title" data-aos="fade-up">
         <h2>Gallary</h2>
         <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
       </div>

       <div class="container">
         <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
           <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
             <li data-filter="*" class="filter-active">All</li>
             <li data-filter=".filter-app">Wedding</li>
             <li data-filter=".filter-product">Ceremony</li>
             <li data-filter=".filter-branding">Honeymoon</li>
           </ul>
           <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
               <img src="assets/img/Gallary/new1.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>App 1</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/Gallary/new1.jpg" title="App 1" data-gallery="portfolio-gallery-app"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                 <a href="index.html" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
               </div>
             </div>
             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
               <img src="assets/img/Gallary/new2.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>Product 1</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/Gallary/img4.jpg" title="Product 1" data-gallery="portfolio-gallery-product"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                 <a href="portfolio-details.html" title="More Details" class="details-link"><i
                     class="bi bi-link-45deg"></i></a>
               </div>
             </div>
             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
               <img src="assets/img/home.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>Branding 1</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/Gallary/img6.jpg" title="Branding 1" data-gallery="portfolio-gallery-branding"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                 <a href="portfolio-details.html" title="More Details" class="details-link"><i
                     class="bi bi-link-45deg"></i></a>
               </div>
             </div>
             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
               <img src="assets/img/home1.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>App 2</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/Gallary/img8.jpg" title="App 2" data-gallery="portfolio-gallery-app"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                 <a href="portfolio-details.html" title="More Details" class="details-link"><i
                     class="bi bi-link-45deg"></i></a>
               </div>
             </div>
             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
               <img src="assets/img/Gallary/img9.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>Product 2</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/Gallary/img1.jpg" title="Product 2" data-gallery="portfolio-gallery-product"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                 <a href="portfolio-details.html" title="More Details" class="details-link"><i
                     class="bi bi-link-45deg"></i></a>
               </div>
             </div>
             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
               <img src="assets/img/Gallary/new1.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>Branding 2</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/Gallary/img8.jpg" title="Branding 2" data-gallery="portfolio-gallery-branding"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                 <a href="portfolio-details.html" title="More Details" class="details-link"><i
                     class="bi bi-link-45deg"></i></a>
               </div>
             </div>
             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
               <img src="assets/img/Gallary/img2.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>App 3</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/Gallary/img1.jpg" title="App 3" data-gallery="portfolio-gallery-app"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                 <a href="portfolio-details.html" title="More Details" class="details-link"><i
                     class="bi bi-link-45deg"></i></a>
               </div>
             </div>
             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
               <img src="assets/img/home1.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>Product 3</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/home.jpg" title="Product 3" data-gallery="portfolio-gallery-product"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                 <a href="portfolio-details.html" title="More Details" class="details-link"><i
                     class="bi bi-link-45deg"></i></a>
               </div>
             </div>
             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
               <img src="assets/img/masonry-portfolio/masonry-portfolio-9.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>Branding 3</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/masonry-portfolio/masonry-portfolio-9.jpg" title="Branding 2"
                   data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i
                     class="bi bi-zoom-in"></i></a>
                 <a href="portfolio-details.html" title="More Details" class="details-link"><i
                     class="bi bi-link-45deg"></i></a>
               </div>
             </div>

           </div>

         </div>

       </div>

     </section> -->

     <section id="gallary" class="portfolio section">
       <div class="container section-title" data-aos="fade-up">
         <h2>Gallary</h2>
         <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
       </div>

       <div class="container">
         <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
           <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
             <li data-filter="*" class="filter-active">All</li>
             <li data-filter=".filter-app">Wedding</li>
             <li data-filter=".filter-product">Ceremony</li>
             <li data-filter=".filter-branding">Honeymoon</li>
           </ul>

           <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

             <!-- ========================================================= -->
             <!-- 🩵 WEDDING SECTION (filter-app) -->
             <!-- ========================================================= -->

             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
               <img src="assets/img/Gallary/new1.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>App 1</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/Gallary/img5.jpg" title="App 1" data-gallery="portfolio-gallery-app"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
               </div>
               <div class="portfolio-info">
                 <h4>App 1</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/janvi (1).jpg" title="App 1" data-gallery="portfolio-gallery-app"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
               </div>
             </div>

             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
               <img src="assets/img/home1.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>App 2</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/Gallary/img8.jpg" title="App 2" data-gallery="portfolio-gallery-app"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
               </div>
             </div>

             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
               <img src="assets/img/Gallary/img2.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>App 3</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/Gallary/img1.jpg" title="App 3" data-gallery="portfolio-gallery-app"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
               </div>
             </div>

             <!-- ========================================================= -->
             <!-- 💛 CEREMONY SECTION (filter-product) -->
             <!-- ========================================================= -->

             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
               <img src="assets/img/Gallary/new2.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>Product 1</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/Gallary/img4.jpg" title="Product 1" data-gallery="portfolio-gallery-product"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
               </div>
             </div>

             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
               <img src="assets/img/Gallary/img9.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>Product 2</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/Gallary/img1.jpg" title="Product 2" data-gallery="portfolio-gallery-product"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
               </div>
             </div>

             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
               <img src="assets/img/home1.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>Product 3</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/home.jpg" title="Product 3" data-gallery="portfolio-gallery-product"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
               </div>
             </div>

             <!-- ========================================================= -->
             <!-- 💖 HONEYMOON SECTION (filter-branding) -->
             <!-- ========================================================= -->

             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
               <img src="assets/img/home.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>Branding 1</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/Gallary/img6.jpg" title="Branding 1" data-gallery="portfolio-gallery-branding"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
               </div>
             </div>

             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
               <img src="assets/img/Gallary/new1.jpg" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>Branding 2</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="assets/img/Gallary/img8.jpg" title="Branding 2" data-gallery="portfolio-gallery-branding"
                   class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
               </div>
             </div>

             <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
               <img src="#" class="img-fluid" alt="">
               <div class="portfolio-info">
                 <h4>Branding 3</h4>
                 <p>Lorem ipsum, dolor sit</p>
                 <a href="#" title="Branding 3"
                   data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
               </div>
             </div>

           </div>
         </div>
       </div>
     </section>












     <!-- 🌸 Modern RSVP Form Section -->
     <section id="rsvpform" class="contact-form section-padding30 py-5 mt-5"
       style="background: linear-gradient(135deg, #f2fffd, #e9f7ef);">
       <div class="container" data-aos="fade-up">
         <div class="row justify-content-center">
           <!-- <div class="col-lg-6">
            <div class="d-flex justify-content-between">
              <img src="assets/img/Gallary/Akash & Janvi.png" style="border-radius: 15px;" height="620rem" width="600px" alt="">
            </div>
          </div> -->

           <div class="container d-flex justify-content-center align-items-center py-5">
             <div class="rsvp-card bg-white rounded-4 shadow-lg overflow-hidden d-flex flex-column flex-md-row">

               <!-- Left Illustration -->
               <div class="rsvp-image d-flex align-items-center justify-content-center p-4">
                 <img src="assets/img/ganesh.png" alt="RSVP Illustration" class="img-fluid" />
               </div>

               <!-- Right Form -->
               <div class="rsvp-form p-5 flex-grow-1">
                 <h2 class="fw-bold mb-2 text-dark">Reserve Your Seat</h2>
                 <p class="text-secondary mb-4">Join us for an unforgettable experience. Fill in your details to confirm attendance.</p>

                 <form action="forms/bookSeat.php" method="POST" class="needs-validation" novalidate>
                   <div class="form-floating mb-3">
                     <input type="text" class="form-control modern-input" id="name" name="name" placeholder="Your Name" required>
                     <label for="name">Your Name</label>
                   </div>

                   <div class="form-floating mb-3">
                     <input type="email" class="form-control modern-input" id="email" name="email" placeholder="Your Email" required>
                     <label for="email">Your Email</label>
                   </div>

                   <div class="form-floating mb-3">
                     <select class="form-select modern-input" id="guests" name="guests" required>
                       <option selected disabled>Select Guests</option>
                       <option>1 Guest</option>
                       <option>2 Guests</option>
                       <option>3 Guests</option>
                       <option>4 Guests</option>
                     </select>
                     <label for="guests">Number of Guests</label>
                   </div>

                   <div class="form-floating mb-4">
                     <textarea class="form-control modern-input" placeholder="Leave a message" id="message" name="message" style="height: 100px;"></textarea>
                     <label for="message">Your Message</label>
                   </div>

                   <button type="submit" class="btn btnrsvp w-100 py-2 fw-semibold">
                     Confirm Now →
                   </button>

                   <div class="text-center mt-1">
                     <small class="text-muted">
                       <img src="assets/img/Gallary/dec.png" alt="">
                     </small>
                   </div>
                 </form>
               </div>
             </div>
           </div>

           <!-- ✨ CSS Styling -->
           <style>
             /* Card Container */
             .rsvp-card {
               width: 90%;
               max-width: 900px;
               border: 1px solid #f1f1f1;
               transition: all 0.3s ease;
             }

             .rsvp-card:hover {
               transform: translateY(-3px);
               box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
             }

             /* Illustration Section */
             .rsvp-image {
               flex: 1;
               background: #f9fafb;
             }

             .rsvp-image img {
               max-width: 320px;
               filter: drop-shadow(0 6px 10px rgba(0, 0, 0, 0.1));
             }

             /* Form Section */
             .rsvp-form {
               flex: 1;
               background: #ffffff;
             }

             .rsvp-form h2 {
               font-size: 1.8rem;
               letter-spacing: 0.3px;
             }

             /* Inputs */
             .modern-input {
               border: 1px solid #ddd;
               background-color: #fafafa;
               transition: all 0.3s ease;
             }

             .modern-input:focus {
               border-color: #4ea1a0;
               background-color: #fff;
               box-shadow: 0 0 0 0.2rem rgba(78, 161, 160, 0.15);
             }

             /* Button */
             .btnrsvp {
               background: linear-gradient(135deg, #7de08cff, rgb(41, 160, 105));
               color: #fff;
               border: none;
               border-radius: 30px;
               font-size: 1rem;
               transition: all 0.3s ease;
             }

             .btnrsvp:hover {
               background: linear-gradient(135deg, #5aa5a3, #3e8d8c);
               box-shadow: 0 6px 20px rgba(80, 160, 158, 0.3);
               transform: translateY(-2px);
             }

             /* Responsive */
             @media (max-width: 768px) {
               .rsvp-card {
                 flex-direction: column;
                 text-align: center;
               }

               .rsvp-form {
                 padding: 2rem !important;
               }

               .rsvp-image img {
                 max-width: 250px;
               }
             }
           </style>

         </div>
       </div>
     </section>
     <!-- Form End RSVP -->



     <!-- One -->
     <!-- Recent Posts Section -->
     <section id="recent-posts" class="recent-posts section">
       <!-- Section Title -->
       <div class="container section-title" data-aos="fade-up">
         <h2>Preveding Shootings</h2>
         <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
       </div><!-- End Section Title -->
       <div class="container">
         <div class="row gy-4">
           <div class="col-xl-4 col-md-6 p-4" data-aos="fade-up" data-aos-delay="100">
             <article class="card border-0 shadow-lg rounded-4 overflow-hidden">
               <div class="ratio ratio-16x9 position-relative">
                 <video controls controlsList="nodownload noremoteplayback" disablePictureInPicture muted
                   poster="assets/img/home.jpg" class="w-100 rounded-top">
                   <source src="assets/img/Gallary/video.mp4" type="video/mp4">
                   Your browser does not support the video tag.
                 </video>
               </div>
               <div class="card-body text-center p-4 bg-light">
                 <p class="text-uppercase small fw-semibold text-secondary mb-1">💞 Pre-Wedding Moments</p>
                 <h2 class="title fs-5 fw-bold text-dark mb-3">
                   <a href="#" class="text-decoration-none text-dark hover-pink">A Love Story Captured Forever 🎥</a>
                 </h2>

                 <div class="d-flex align-items-center justify-content-center gap-3">
                   <img src="assets/img/Gallary/hero.webp" alt="Couple" class="img-fluid rounded-circle"
                     style="width: 45px; height: 45px; object-fit: cover;">
                   <div class="post-meta text-start">
                     <p class="post-author fw-semibold mb-0">Akash ❤️ Janvi</p>
                     <p class="post-date small text-muted mb-0">
                       <time datetime="2025-01-01">January 1, 2025</time>
                     </p>
                   </div>
                 </div>
               </div>
             </article>
           </div>
           <style>
             .hover-pink:hover {
               color: #ff5c8d !important;
             }

             .card {
               transition: transform 0.4s ease, box-shadow 0.4s ease;
             }

             .card:hover {
               transform: translateY(-10px);
               box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
             }

             .post-category {
               letter-spacing: 1px;
               color: #ff5c8d;
               font-weight: 600;
             }
           </style><!-- End post list item -->


           <!-- Two -->
           <!-- New Vid Start -->
           <div class="col-xl-4 col-md-6 p-4" data-aos="fade-up" data-aos-delay="300">
             <article class="card border-0 shadow-lg rounded-4 overflow-hidden">
               <div class="ratio ratio-16x9 position-relative">
                 <video controls controlsList="nodownload noremoteplayback" disablePictureInPicture muted
                   poster="assets/img/home1.jpg" class="w-100 rounded-top">
                   <source src="/assets/img/Gallary/video.mp4" type="video/mp4">
                   Your browser does not support the video tag.
                 </video>
               </div>
               <div class="card-body text-center p-4 bg-light">
                 <p class="text-uppercase small fw-semibold text-secondary mb-1">💞 Pre-Wedding Moments</p>
                 <h2 class="title fs-5 fw-bold text-dark mb-3">
                   <a href="#" class="text-decoration-none text-dark hover-pink">A Love Story Captured Forever 🎥</a>
                 </h2>
                 <div class="d-flex align-items-center justify-content-center gap-3">
                   <img src="assets/img/Gallary/hero.webp" alt="Couple" class="img-fluid rounded-circle"
                     style="width: 45px; height: 45px; object-fit: cover;">
                   <div class="post-meta text-start">
                     <p class="post-author fw-semibold mb-0">Akash ❤️ Janvi</p>
                     <p class="post-date small text-muted mb-0">
                       <time datetime="2025-01-01">January 1, 2025</time>
                     </p>
                   </div>
                 </div>
               </div>
             </article>
           </div>
           <!-- End post list item -->

           <!-- Third -->
           <!-- Post Start -->
           <div class="col-xl-4 col-md-6 p-4" data-aos="fade-up" data-aos-delay="500">
             <article class="card border-0 shadow-lg rounded-4 overflow-hidden">
               <div class="ratio ratio-16x9 position-relative">
                 <video controls controlsList="nodownload noremoteplayback" disablePictureInPicture muted
                   poster="assets/img/Gallary/img2.jpg" class="w-100 rounded-top">
                   <source src="/assets/img/Gallary/video.mp4" type="video/mp4">
                   Your browser does not support the video tag.
                 </video>
               </div>

               <script>
                 document.addEventListener('contextmenu', e => {
                   if (e.target.tagName === 'VIDEO') e.preventDefault();
                 });
               </script>
               <div class="card-body text-center p-4 bg-light">
                 <p class="text-uppercase small fw-semibold text-secondary mb-1">💞 Pre-Wedding Moments</p>
                 <h2 class="title fs-5 fw-bold text-dark mb-3">
                   <a href="#" class="text-decoration-none text-dark hover-pink">A Love Story Captured Forever 🎥</a>
                 </h2>
                 <div class="d-flex align-items-center justify-content-center gap-3">
                   <img src="assets/img/Gallary/hero.webp" alt="Couple" class="img-fluid rounded-circle"
                     style="width: 45px; height: 45px; object-fit: cover;">
                   <div class="post-meta text-start">
                     <p class="post-author fw-semibold mb-0">Akash ❤️ Janvi</p>
                     <p class="post-date small text-muted mb-0">
                       <time datetime="2025-01-01">January 1, 2025</time>
                     </p>
                   </div>
                 </div>
               </div>
             </article>
           </div>
         </div>
       </div>
     </section><!-- /Recent Posts Section -->


     <!-- Contact Section -->
     <section id="contact" class="contact section light-background">
       <!-- Section Title -->
       <div class="container section-title" data-aos="fade-up">
         <h2>Contact</h2>
         <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
       </div><!-- End Section Title -->
       <div class="container" data-aos="fade" data-aos-delay="100">
         <div class="mb-4" data-aos="fade-up" data-aos-delay="200">
           <iframe
             src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3717.7256368990993!2d74.73869371096133!3d21.282325278939386!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bdf1f6ba6242b93%3A0xf8f6ca7d969aa697!2sManmeera%20Mangal%20Karyalay!5e0!3m2!1sen!2sin!4v1759850868369!5m2!1sen!2sin"
             width="100%" height="270px" style="border:0;" allowfullscreen="" loading="lazy"
             referrerpolicy="no-referrer-when-downgrade"></iframe>
         </div><!-- End Google Maps -->

         <div class="row gy-4">

           <div class="col-lg-4">
             <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
               <i class="bi bi-geo-alt flex-shrink-0"></i>
               <div>
                 <h3>Address</h3>
                 <p>Manmira Multi-Purpous Hall Virdel Road Shindkheda Dist Dhule (425406)</p>
               </div>
             </div><!-- End Info Item -->

             <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
               <i class="bi bi-telephone flex-shrink-0"></i>
               <div>
                 <h3>Call Us</h3>
                 <p>+91 9579970763</p>
               </div>
             </div><!-- End Info Item -->

             <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
               <i class="bi bi-envelope flex-shrink-0"></i>
               <div>
                 <h3>Email Us</h3>
                 <p>patilakash2601@gmail.com</p>
               </div>
             </div><!-- End Info Item -->

           </div>

           <div class="col-lg-8">
             <form action="./forms/contact.php" method="POST" class="" data-aos="fade-up" data-aos-delay="200">
               <div class="row gy-4">

                 <!-- Name -->
                 <div class="col-md-6">
                   <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                 </div>

                 <!-- Email -->
                 <div class="col-md-6">
                   <input type="email" name="email" class="form-control" placeholder="Your Email" required
                     pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                     title="Enter a valid email address (e.g., example@gmail.com)">
                 </div>

                 <!-- Subject -->
                 <div class="col-md-12">
                   <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                 </div>

                 <!-- Message -->
                 <div class="col-md-12">
                   <textarea name="message" class="form-control" rows="6" placeholder="Message" required></textarea>
                 </div>

                 <!-- Button -->
                 <div class="contactbtn text-center">
                   <button type="submit" class="button">
                     Apply Now
                     <svg fill="currentColor" viewBox="0 0 24 24" class="icon" width="20" height="20">
                       <path clip-rule="evenodd" fill-rule="evenodd"
                         d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zm4.28 10.28a.75.75 0 000-1.06l-3-3a.75.75 0 10-1.06 1.06l1.72 1.72H8.25a.75.75 0 000 1.5h5.69l-1.72 1.72a.75.75 0 101.06 1.06l3-3z" />
                     </svg>
                   </button>
                 </div>

               </div>
             </form>


           </div><!-- End Contact Form -->
         </div>
       </div>
     </section><!-- /Contact Section -->





   </main>

   <footer id="footer" class="footer dark-background">
     <div class="container">
       <h3 class="sitename">Akash Weddings</h3>
       <p>Et aut eum quis fuga eos sunt ipsa nihil. Labore corporis magni eligendi fuga maxime saepe commodi placeat.</p>
       <div class="social-links d-flex justify-content-center">
         <a href="#"><i class="bi bi-twitter-x"></i></a>
         <a href="#"><i class="bi bi-facebook"></i></a>
         <a href="#"><i class="bi bi-instagram"></i></a>
         <a href="#"><i class="bi bi-skype"></i></a>
         <a href="#"><i class="bi bi-linkedin"></i></a>
       </div>
       <div class="container">
         <div class="copyright">
           <span>Copyright</span> <strong class="px-1 sitename">Akash Wedding</strong> <span>All Rights Reserved</span>
         </div>
         <div class="credits">
           Designed by <a href="#">Aksh Weds</a>
         </div>
       </div>
     </div>
   </footer>

   <!-- Scroll Top -->
   <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
       class="bi bi-arrow-up-short"></i></a>

   <!-- Preloader -->
   <div id="preloader"></div>

   <!-- Vendor JS Files -->
   <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
   <script src="assets/vendor/php-email-form/validate.js"></script>
   <script src="assets/vendor/aos/aos.js"></script>
   <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
   <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
   <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
   <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
   <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

   <!-- Main JS File -->
   <script src="assets/js/main.js"></script>
   <script src="assets/js/countdown.js"></script>

   <script>
     var d = new Date(new Date().getTime() + 200 * 120 * 120 * 2000);

     // default example
     simplyCountdown('.simply-countdown-one', {
       year: d.getFullYear(),
       month: d.getMonth() + 1,
       day: d.getDate()
     });

     //jQuery example
     $('#simply-countdown-losange').simplyCountdown({
       year: d.getFullYear(),
       month: d.getMonth() + 1,
       day: d.getDate(),
       enableUtc: false
     });
   </script>

   <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->
   <script src="./assets/js/sweetalert.js"></script>
   <?php
    if (isset($_SESSION['status']) && $_SESSION['status'] != ''):
      $status = $_SESSION['status'];
      $status_code = $_SESSION['status_code'];
      unset($_SESSION['status']);
      unset($_SESSION['status_code']);
    ?>
     <script>
       Swal.fire({
         icon: "<?php echo $status_code; ?>",
         title: "<?php echo $status; ?>",
         showConfirmButton: true,
         timer: 2000,
         timerProgressBar: true,
         button: "OK, Done!",
       });
     </script>
   <?php endif; ?>



 </body>

 </html>