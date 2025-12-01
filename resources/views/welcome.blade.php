<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>SmartChef — Landing</title>
    <style>
        /* -----------------------------------------
       Reset & Base
    ------------------------------------------*/
        :root {
            --brown: #5a2f1a;
            --gold: #d19b45;
            --accent: #ff7a59;
            --muted: #8b8b8b;
            --bg: #f7f6f4;
            --card: #ffffff;
            --container: 1200px;
            --radius: 18px;
        }

        * {
            box-sizing: border-box
        }

        html,
        body {
            height: 100%
        }

        body {
            margin: 0;
            font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            color: #222;
            background: linear-gradient(180deg, #fbfaf9 0%, #f7f6f4 100%);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        a {
            color: inherit;
            text-decoration: none
        }

        img {
            max-width: 100%;
            display: block
        }

        /* -----------------------------------------
       Layout container
    ------------------------------------------*/
        .wrap {
            max-width: var(--container);
            margin: 0 auto;
            padding: 40px 24px;
        }

        /* -----------------------------------------
       Header / Navbar
    ------------------------------------------*/
        header {
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(6px);
            z-index: 40;
            border-bottom: 1px solid rgba(0, 0, 0, 0.04);
        }

        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            max-width: var(--container);
            margin: 0 auto;
            padding: 12px 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            color: var(--accent);
            font-size: 18px;
            letter-spacing: 0.6px;
        }

        .brand .logo {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--gold), var(--accent));
            display: inline-grid;
            place-items: center;
            color: #fff;
            font-weight: 800;
            font-size: 14px;
        }

        .brand .logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: inherit;
        }

        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 18px;
            align-items: center;
        }

        nav ul li {
            font-size: 14px;
            color: #333
        }

        .nav-actions {
            display: flex;
            gap: 10px;
            align-items: center
        }

        .btn {
            background: linear-gradient(180deg, var(--accent), #ff5a3a);
            color: #fff;
            padding: 10px 14px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 6px 18px rgba(255, 90, 70, 0.14);
        }

        .icon-btn {
            background: transparent;
            border: 1px solid rgba(0, 0, 0, 0.06);
            padding: 8px;
            border-radius: 10px
        }

        /* -----------------------------------------
       Hero
    ------------------------------------------*/
        .hero {
            display: grid;
            grid-template-columns: 1fr 540px;
            align-items: center;
            gap: 40px;
            padding: 48px 0 80px;
        }

        .hero .content h1 {
            font-family: "Playfair Display", serif;
            font-size: 36px;
            margin: 0 0 18px;
            line-height: 1.05;
            color: #1f1f1f;
        }

        .hero p.lead {
            color: var(--muted);
            margin: 0 0 22px;
            max-width: 520px;
        }

        .hero-cta {
            display: flex;
            gap: 14px;
            align-items: center
        }

        .hero-cta .btn {
            padding: 12px 18px;
            border-radius: 30px
        }

        /* blob image */
        .hero-visual {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 360px;
        }

        .blob {
            width: 520px;
            height: 360px;
            background: linear-gradient(135deg, #fff 0%, #fff 40%, #FFF7EB 100%);
            border-radius: 48% 52% 48% 52% / 44% 46% 54% 56%;
            display: block;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(21, 21, 21, 0.08);
            position: relative;
        }

        .blob img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transform: none;
            will-change: transform;
        }

        /* decorative light shape */
        .hero .bg-deco {
            position: absolute;
            right: -60px;
            top: -40px;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: linear-gradient(180deg, #FFF7EA, rgba(255, 240, 220, 0.2));
            filter: blur(12px);
            z-index: -1;
        }

        /* -----------------------------------------
       Special Dish (three icons)
    ------------------------------------------*/
        .special-dish {
            text-align: center;
            padding: 28px 0 12px;
        }

        .special-dish h3 {
            margin: 8px 0 10px;
            font-size: 24px
        }

        .special-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 26px;
            margin-top: 22px;
        }

        .dish-card {
            background: var(--card);
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 10px 30px rgba(20, 20, 20, 0.04);
            text-align: center;
        }

        .dish-thumb {
            width: 120px;
            height: 120px;
            margin: 0 auto;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dish-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .dish-title {
            font-weight: 700;
            margin-top: 12px
        }

        .dish-desc {
            color: var(--muted);
            font-size: 14px;
            margin-top: 8px
        }

        /* -----------------------------------------
       Featured (image left text right)
    ------------------------------------------*/
        .featured {
            display: flex;
            gap: 28px;
            align-items: center;
            margin: 46px 0;
            padding: 28px 12px;
            background: linear-gradient(180deg, #ffffff00, #fffefc);
            border-radius: 20px;
        }

        .featured .feat-img {
            width: 360px;
            height: 220px;
            border-radius: 24px;
            overflow: hidden;
            flex-shrink: 0;
            box-shadow: 0 30px 50px rgba(12, 12, 12, 0.06);
        }

        .featured .feat-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .featured .feat-content h3 {
            font-size: 22px;
            margin: 0 0 12px
        }

        .featured .feat-content p {
            color: var(--muted);
            line-height: 1.6
        }

        .featured .feat-content .btn {
            margin-top: 16px
        }

        /* -----------------------------------------
       Menu preview cards
    ------------------------------------------*/
        .menu-preview {
            margin-top: 18px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .menu-card {
            background: var(--card);
            border-radius: 14px;
            padding: 12px;
            border: 1px solid rgba(0, 0, 0, 0.03);
            box-shadow: 0 20px 40px rgba(20, 20, 20, 0.04);
        }


        .menu-card .m-thumb {
            width: 100%;
            height: 220px;
            border-radius: 20px;
            overflow: hidden;
        }

        .menu-card .m-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }


        .menu-card h4 {
            margin: 10px 0 6px;
            font-size: 15px
        }

        .menu-card .meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            color: var(--muted)
        }

        /* -----------------------------------------
       Testimonial
    ------------------------------------------*/
        .testi {
            display: flex;
            gap: 26px;
            align-items: center;
            margin: 40px 0 10px;
        }

        .testi .faces {
            display: flex;
            gap: 10px;
            align-items: center
        }

        .face {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid #fff;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08)
        }

        .quote {
            flex: 1;
            background: linear-gradient(180deg, #fff, #fff);
            padding: 18px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03)
        }

        .quote p {
            margin: 0;
            color: var(--muted);
            line-height: 1.6
        }

        .quote .who {
            margin-top: 12px;
            font-weight: 700;
            font-size: 14px
        }

        /* -----------------------------------------
       Mobile promo band
    ------------------------------------------*/
        .promo {
            margin-top: 46px;
            border-radius: 14px;
            background: var(--brown);
            color: #fff;
            padding: 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .promo .text h3 {
            margin: 0 0 8px;
            font-size: 20px
        }

        .promo .text p {
            margin: 0;
            color: rgba(255, 255, 255, 0.86)
        }

        .mock-phone {
            width: 140px;
            height: 240px;
            border-radius: 18px;
            background: linear-gradient(180deg, #fff, #fff);
            padding: 12px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.18);
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
        }

        .mock-phone .mini-hero {
            width: 100%;
            height: 120px;
            border-radius: 12px;
            overflow: hidden
        }

        .mock-phone .mini-hero img {
            width: 100%;
            height: 100%;
            object-fit: cover
        }

        .mock-phone .mini-cta {
            margin-top: 12px;
            width: 100%
        }

        /* -----------------------------------------
       Footer
    ------------------------------------------*/
        footer {
            margin-top: 36px;
            padding: 26px 0;
            border-top: 1px solid rgba(0, 0, 0, 0.04)
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            align-items: start
        }

        .small {
            font-size: 13px;
            color: var(--muted)
        }

        /* -----------------------------------------
       Responsive
    ------------------------------------------*/
        @media (max-width:1024px) {
            .hero {
                grid-template-columns: 1fr 420px
            }

            .blob {
                width: 420px;
                height: 300px
            }

            .featured {
                flex-direction: column;
                align-items: flex-start
            }

            .featured .feat-img {
                width: 100%;
                height: 260px
            }

            .menu-preview {
                grid-template-columns: repeat(2, 1fr)
            }

            .special-grid {
                grid-template-columns: repeat(2, 1fr)
            }
        }

        @media (max-width:720px) {
            .wrap {
                padding: 18px
            }

            nav ul {
                display: none
            }

            .nav .menu-toggle {
                display: inline-flex
            }

            .hero {
                grid-template-columns: 1fr;
                gap: 24px;
                padding: 36px 0
            }

            .blob {
                width: 100%;
                height: 260px;
                border-radius: 28px
            }

            .hero .bg-deco {
                display: none
            }

            .special-grid {
                grid-template-columns: 1fr
            }

            .menu-preview {
                grid-template-columns: 1fr
            }

            .footer-grid {
                grid-template-columns: 1fr
            }

            .promo {
                flex-direction: column;
                align-items: center;
                text-align: center
            }
        }

        /* menu toggle for mobile */
        .menu-toggle {
            display: none;
            background: transparent;
            border: 0;
            padding: 8px;
            border-radius: 10px
        }

        .mobile-nav {
            display: none;
            position: fixed;
            left: 0;
            right: 0;
            top: 64px;
            background: #fff;
            z-index: 60;
            padding: 18px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06)
        }

        .mobile-nav a {
            display: block;
            padding: 8px 0;
            color: #333
        }

        .mobile-nav.open {
            display: block
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <header>
        <div class="nav">
            <div class="brand">
                <div class="logo">
                    <img src="{{ asset('a/topi_koki.jpg') }}" alt="SmartChef logo">
                </div>
                <div>
                    <div style="font-size:14px">SMARTCHEF</div>
                    <div style="font-size:11px;color:var(--muted);margin-top:2px">Deliciously simple</div>
                </div>
            </div>

            <nav>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#special">Speciality</a></li>
                    <li><a href="#menu">Menu</a></li>
                    <li><a href="#testimonial">Testimonial</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>

            <div class="nav-actions">
                <button class="icon-btn" title="Search">🔍</button>
                <button class="icon-btn" title="Favorites">♡</button>
                <button class="btn">My Account</button>
                <button class="menu-toggle" aria-label="menu" onclick="toggleMobileNav()">☰</button>
            </div>
        </div>
        <div id="mobileNav" class="mobile-nav" aria-hidden="true">
            <a href="#home">Home</a>
            <a href="#special">Speciality</a>
            <a href="#menu">Menu</a>
            <a href="#testimonial">Testimonial</a>
            <a href="#contact">Contact</a>
        </div>
    </header>

    <main class="wrap">
        <!-- HERO -->
        <section id="home" class="hero">
            <div class="content">
                <h1>Food Tastes Better When You Eat It With Your Family</h1>
                <p class="lead">Nikmati sajian berkualitas dengan nuansa hangat. Resep klasik, bahan segar, dan
                    pengalaman makan yang membuat momen jadi istimewa.</p>
                <div class="hero-cta">
                    <button class="btn">Order Now</button>
                    <a class="small" href="#menu" style="align-self:center;color:var(--accent);font-weight:600">See
                        Menu →</a>
                </div>
            </div>

            <div class="hero-visual">
                <div class="blob" aria-hidden="true">
                    <img src="https://meduonline.co.id/wp-content/uploads/2025/02/Makanan-Prancis-Terenak-yang-Harus-Dicoba.jpg"
                        alt="Delicious dessert">
                </div>
                <div class="bg-deco" aria-hidden="true"></div>
            </div>
        </section>

        <!-- Special Dish -->
        <section id="special" class="special-dish">
            <h3>Our Special Dish</h3>
            <p class="small">Pilih hidangan unggulan kami yang dibuat dengan cinta dan bahan pilihan.</p>
            <div class="special-grid" style="margin-top:18px">
                <div class="dish-card">
                    <div class="dish-thumb">
                        <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?q=80&w=800&auto=format&fit=crop&ixlib=rb-4.0.3&s=charred-avocado"
                            alt="Charred Avocado">
                    </div>
                    <div class="dish-title">Charred Avocado</div>
                    <div class="dish-desc">Jajanan segar, tekstur renyah, dan saus spesial rumah kami.</div>
                </div>

                <div class="dish-card">
                    <div class="dish-thumb">
                        <img src="{{ asset('a/crispy_potatoes.webp') }}" alt="Crispy Potatoes">
                    </div>
                    <div class="dish-title">Crispy Potatoes</div>
                    <div class="dish-desc">Kentang pilihan, digoreng pas, renyah di luar lembut di dalam.</div>
                </div>

                <div class="dish-card">
                    <div class="dish-thumb">
                        <img src="{{ asset('a/multigrain_sereal.jpeg') }}" alt="Multigrain Hot Cereal">
                    </div>
                    <div class="dish-title">Multigrain Hot Cereal</div>
                    <div class="dish-desc">Penuh serat, hangat, dan sempurna untuk memulai hari.</div>
                </div>
            </div>
        </section>

        <!-- Featured -->
        <section class="featured" aria-labelledby="featuredTitle">
            <div class="feat-img">
                <img src="{{ asset('a/featured_meal.jpeg') }}" alt="Featured meal">
            </div>
            <div class="feat-content">
                <h3 id="featuredTitle">Master of Italian Cuisine</h3>
                <p>Kami meracik resep Italia dengan sentuhan modern. Setiap piring diracik untuk memaksimalkan rasa —
                    dari herbal segar hingga saus yang dimasak lambat.</p>
                <button class="btn">Book Now</button>
            </div>
        </section>

        <!-- Our Special Menu (cards) -->
        <section id="menu" style="margin-top:10px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;">
                <div>
                    <h3 style="margin:0 0 6px">Our Special Menu</h3>
                    <p class="small" style="max-width:420px;">Intip beberapa menu andalan kami. Klik order untuk
                        memesan langsung atau lihat menu lengkap.</p>
                    <div style="margin-top:12px">
                        <button class="btn">View Our Menu</button>
                    </div>
                </div>

                <div style="flex:1"></div>
            </div>

            <div class="menu-preview" style="margin-top:18px">
                <div class="menu-card">
                    <div class="m-thumb">
                        <img src="{{ asset('a/french_macarons.jpg') }}" alt="French Macarons">
                    </div>
                    <h4>French Macarons</h4>
                    <div class="meta"><span>$15.30</span><a href="#"
                            style="color:var(--accent);font-weight:700">Order Now</a></div>
                </div>

                <div class="menu-card">
                    <div class="m-thumb">
                        <img src="https://images.unsplash.com/photo-1586190848861-99aa4a171e90?q=80&w=1200&auto=format&fit=crop&ixlib=rb-4.0.3&s=41a7d3b6f3d3a2c9f8e1d0b7a4c5e1f2"
                            alt="">
                    </div>
                    <h4>Grilled Burger</h4>
                    <div class="meta"><span>$15.30</span><a href="#"
                            style="color:var(--accent);font-weight:700">Order Now</a></div>
                </div>

                <div class="menu-card">
                    <div class="m-thumb">
                        <img src="{{ asset('a/healthy_bowl.jpg') }}"alt="">
                    </div>
                    <h4>Healthy Bowl</h4>
                    <div class="meta"><span>$15.30</span><a href="#"
                            style="color:var(--accent);font-weight:700">Order Now</a></div>
                </div>
            </div>
        </section>

        <!-- Testimonial -->
        <section id="testimonial" style="margin-top:28px">
            <div class="testi">
                <div class="faces">
                    <div class="face"><img
                            src="https://images.unsplash.com/photo-1502685104226-ee32379fefbe?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.0.3&s=5f0a3e1d6d2b3c4a5f6e7b8c9a0b1c2d"
                            alt=""></div>
                    <div class="face" style="transform:translateX(-12px)"><img
                            src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.0.3&s=de1f2e3d4c5b6a7f8e9d0c1b2a3f4e5d"
                            alt=""></div>
                </div>
                <div class="quote" id="quoteBox">
                    <p id="quoteText">"Makanannya luar biasa, pelayanan cepat, dan suasananya hangat. Rekomendasi untuk
                        makan bersama keluarga!"</p>
                    <div class="who" id="quoteWho">— John Doe, CEO</div>
                </div>
            </div>
        </section>

        <!-- Promo band -->
        <section class="promo" aria-label="mobile app promo">
            <div class="text">
                <h3>Now You Can Order on Mobile Phone</h3>
                <p class="small">Unduh aplikasi kami dan pesan makanan favoritmu langsung dari ponsel. Dapatkan promo
                    khusus pengguna baru.</p>
                <div style="margin-top:12px">
                    <button class="btn">Download Now</button>
                </div>
            </div>

            <div class="mock-phone" aria-hidden="true">
                <div class="mini-hero">
                    <img src="https://meduonline.co.id/wp-content/uploads/2025/02/Makanan-Prancis-Terenak-yang-Harus-Dicoba.jpg"
                        alt="">
                </div>
                <div class="mini-cta">
                    <button class="btn" style="width:100%">Order Now</button>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer id="contact">
            <div class="wrap" style="padding-top:12px;padding-bottom:12px">
                <div class="footer-grid">
                    <div>
                        <div class="brand">
                            <div class="logo">
                                <img src="{{ asset('a/topi_koki.jpg') }}" alt="SmartChef logo">
                            </div>
                            <div style="font-weight:700">SMARTCHEF</div>
                        </div>
                        <p class="small" style="margin-top:10px">Kami menyediakan makanan dengan bahan terbaik &
                            citarasa autentik.</p>
                    </div>

                    <div>
                        <strong>Useful Links</strong>
                        <ul style="list-style:none;padding:0;margin-top:8px">
                            <li class="small"><a href="#menu">Menu</a></li>
                            <li class="small"><a href="#special">Speciality</a></li>
                            <li class="small"><a href="#testimonial">Testimonial</a></li>
                            <li class="small"><a href="#contact">Contact</a></li>
                        </ul>
                    </div>

                    <div>
                        <strong>Get in Touch</strong>
                        <p class="small" style="margin:8px 0">+62 812 3456 7890<br />Jl. Contoh Alamat, Kota</p>
                        <div style="display:flex;gap:8px;margin-top:8px">
                            <div class="icon-btn">
                                <i class="fab fa-facebook-f"></i>
                            </div>
                            <div class="icon-btn">
                                <i class="fab fa-instagram"></i>
                            </div>
                            <div class="icon-btn">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="text-align:center;margin-top:18px;color:var(--muted);font-size:13px">© <span
                        id="year"></span> SmartChef. All rights reserved.</div>
            </div>
        </footer>
    </main>

    <script>
        // small helpers
        document.getElementById('year').textContent = new Date().getFullYear();

        // mobile nav toggle
        function toggleMobileNav() {
            const el = document.getElementById('mobileNav');
            el.classList.toggle('open');
            const hidden = el.getAttribute('aria-hidden') === 'true';
            el.setAttribute('aria-hidden', String(!hidden));
        }

        // simple testimonial rotator
        (function() {
            const quotes = [{
                    text: '"Makanannya luar biasa, pelayanan cepat, dan suasananya hangat."',
                    who: '— John Doe, CEO'
                },
                {
                    text: '"Tempat yang cocok untuk keluarga, menu variatif dan rasanya mantap."',
                    who: '— Siti A.'
                },
                {
                    text: '"Delivery cepat dan kemasan rapi. Bakal pesan lagi!"',
                    who: '— Ahmad R.'
                }
            ];
            let idx = 0;
            const qText = document.getElementById('quoteText');
            const qWho = document.getElementById('quoteWho');
            setInterval(() => {
                idx = (idx + 1) % quotes.length;
                qText.style.opacity = 0;
                qWho.style.opacity = 0;
                setTimeout(() => {
                    qText.textContent = quotes[idx].text;
                    qWho.textContent = quotes[idx].who;
                    qText.style.opacity = 1;
                    qWho.style.opacity = 1;
                }, 350);
            }, 4200);
        })();

        // accessibility: close mobile nav on outside click (for small screens)
        document.addEventListener('click', function(e) {
            const nav = document.getElementById('mobileNav');
            const toggle = document.querySelector('.menu-toggle');
            if (!nav || !toggle) return;
            if (window.innerWidth > 720) return;
            if (!nav.classList.contains('open')) return;
            if (nav.contains(e.target) || toggle.contains(e.target)) return;
            nav.classList.remove('open');
            nav.setAttribute('aria-hidden', 'true');
        });
    </script>
</body>

</html>
