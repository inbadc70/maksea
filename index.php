<?php 
session_start(); $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); $notice=$_SESSION['notice']??''; unset($_SESSION['notice']); ?>
<!doctype html>
<html lang="en-IN">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>MAKS Educational Academy | Class 6–12 Tuition in Arumbakkam, Chennai</title>
        <meta name="description" content="Explore tuition for Classes 6 to 12 at MAKS Educational Academy, Arumbakkam, Chennai. Contact us for course and admission enquiries.">
        <meta name="theme-color" content="#ff6100"><link rel="icon" href="assets/logo1.png"><link rel="stylesheet" href="style.css"><script defer src="app.js"></script>
    </head>
    <body>
<header>
    <nav class="wrap nav"><a class="brand" href="#home">
        <img src="assets/logo1.png" alt="MAKS logo" width="52" height="52"><span>MAKS<small>EDUCATIONAL ACADEMY</small></span></a>
        <button class="toggle" aria-expanded="false" aria-controls="menu">☰ <span>Menu</span></button>
        <div id="menu"><a href="#about">About</a><a href="#courses">Courses</a>
        <a href="#why">Why MAKS</a><a href="#results">Results</a>
        <a href="#gallery">Gallery</a><a href="#contact">Contact</a>
        <a class="login" href="/tuition/index.php" target="_blank">Login ↗</a></div></nav>
    </header>
<main id="home">
    <section class="hero">
        <div class="wrap hero-grid"><div>
            <p class="eyebrow">ARUMBAKKAM · CHENNAI</p><h1>Strong foundations.<br><em>Bright futures.</em></h1><p class="lead">Make every lesson count. Explore academic support for students from Class 6 to Class 12 at MAKS Educational Academy.</p>
            <div class="actions"><a class="btn" href="#enquiry">Enquire for admission →</a><a class="outline" href="#courses">Explore classes</a></div><p class="hero-note">Class 6–12 &nbsp; • &nbsp; Learn with confidence</p></div>
            <div class="hero-photo"><img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1100&q=80" alt="Students learning in a classroom" width="1100" height="800" fetchpriority="high">
            <div class="photo-label">A brighter tomorrow starts today.</div>
        </div>
    </div>
</section>
<section class="strip">
    <div class="wrap three">
        <div><b>01</b> Build understanding</div>
        <div><b>02</b> Practise consistently</div>
        <div><b>03</b> Grow in confidence</div>
    </div>
</section>
<section id="about" class="wrap section split">
    <div class="about-art"><img src="assets/logo1.png" alt="MAKS Educational Academy emblem" loading="lazy" width="300" height="300"></div>
    <div><p class="eyebrow">ABOUT THE ACADEMY</p><h2>Learning with purpose.</h2><p>MAKS Educational Academy is a tuition centre in Arumbakkam, Chennai, focused on school-level academic learning. Our aim is to help students strengthen their understanding and approach their studies with confidence.</p>
    <a class="textlink" href="#contact">Get to know us →</a></div>
</section>
<section id="courses" class="soft">
    <div class="wrap section">
        <p class="eyebrow">COURSES & CLASSES</p>
        <h2>Support for every stage.</h2>
        <p>Enquire about subjects, syllabus, batch timings and fees for your class.</p>
        <div class="three cards"><article><span class="num">06–08</span>
        <h3>Middle school</h3>
        <p>Build a solid foundation in core school concepts and study habits.</p>
        <a href="#enquiry" data-class="6–8">Enquire →</a>
    </article><article>
        <span class="num">09–10</span>
        <h3>Secondary school</h3>
        <p>Strengthen subject understanding and prepare for school assessments.</p>
        <a href="#enquiry" data-class="9–10">Enquire →</a>
    </article><article>
        <span class="num">11–12</span>
        <h3>Higher secondary</h3>
        <p>Explore focused academic support for the next stage of education.</p>
        <a href="#enquiry" data-class="11–12">Enquire →</a></article>
    </div></div></section>
<section id="why" class="wrap section">
    <p class="eyebrow">WHY MAKS</p>
    <h2>Our approach to learning.</h2>
    <div class="three cards"><article>
        <h3>Concept clarity</h3>
        <p>Understand the ideas behind the answers.</p>
    </article><article>
        <h3>Regular practice</h3>
        <p>Develop confidence through consistent learning.</p>
    </article><article>
        <h3>Academic focus</h3>
        <p>Keep school learning and individual progress at the centre.</p>
    </article>
</div>
</section>
<section id="results" class="dark">
    <div class="wrap section split"><div>
        <p class="eyebrow">RESULTS & ACHIEVEMENTS</p>
        <h2>Celebrate every milestone.</h2>
    </div>
    <div>
        <p>Contact the academy to learn about student progress and academic achievements.</p>
        <a class="btn" href="#contact">Speak to our team</a>
    </div>
</div>
</section>
<section id="gallery" class="wrap section">
    <p class="eyebrow">GALLERY</p>
    <h2>A glimpse of learning.</h2>
    <div class="three gallery">
        <figure><img loading="lazy" src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=700&q=75" alt="Illustrative classroom learning" width="700" height="450">
        <figcaption>Learning together</figcaption></figure><figure>
            <img loading="lazy" src="https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=700&q=75" alt="Illustrative study materials" width="700" height="450">
            <figcaption>Focused practice</figcaption></figure><figure>
                <img loading="lazy" src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=700&q=75" alt="Illustrative classroom" width="700" height="450">
                <figcaption>Classroom learning</figcaption></figure>
            </div><small>Illustrative photographs; academy photographs will be added when available.</small>
        </section>
<section id="contact" class="soft"><div class="wrap section split contact">
    <div><p class="eyebrow">CONTACT US</p>
    <h2>Start your learning journey.</h2>
    <p>MAKS Educational Academy<br>Jagannatha Nagar 1st Main Rd, Arumbakkam, Chennai, Tamil Nadu 600106</p>
    <p><a href="tel:+919840899958">+91 98408 99958</a>
    <br><a href="mailto:info@makseducationalacademy.com">info@makseducationalacademy.com</a></p>
    <a class="textlink" href="https://www.google.com/maps/search/?api=1&query=MAKS+Educational+Academy+Jagannatha+Nagar+Arumbakkam+Chennai" target="_blank" rel="noopener">Open Google Maps ↗</a>
    <iframe title="Map of Jagannatha Nagar, Arumbakkam" loading="lazy" src="https://maps.google.com/maps?q=Jagannatha%20Nagar%201st%20Main%20Road%20Arumbakkam%20Chennai&output=embed" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
        <form id="enquiry" action="enquiry.php" method="post">
            <h3>Admission enquiry</h3><?php if($notice): ?><p role="status"><?=htmlspecialchars($notice,ENT_QUOTES,'UTF-8')?></p><?php endif; ?>
                <input type="hidden" name="csrf" value="<?=htmlspecialchars($_SESSION['csrf'])?>">
                <label>Parent / guardian name<input name="name" required maxlength="100" autocomplete="name"></label>
                <label>Mobile number<input name="phone" type="tel" required pattern="[0-9+ ()-]{10,18}" maxlength="18" autocomplete="tel"></label>
                <label>Email (optional)<input name="email" type="email" maxlength="150" autocomplete="email"></label>
                <label>Class<select name="class" required>
                    <option value="">Select class</option>
                    <option>6–8</option><option>9–10</option><option>11–12</option>
                </select>
            </label>
            <label>Message (optional)<textarea name="message" maxlength="1000" rows="3"></textarea>
        </label><label class="consent">
            <input type="checkbox" name="consent" value="1" required> I agree to be contacted about this enquiry.</label>
            <button class="btn" type="submit">Submit enquiry →</button>
        </form></div>
    </section>
</main>
<footer><div class="wrap"><b>MAKS Educational Academy</b>
<p>© <?=date('Y')?> MAKS Educational Academy. All rights reserved.</p>
<a href="https://wa.me/919840899958">WhatsApp</a> · <a href="mailto:info@makseducationalacademy.com">Email</a></div>
</footer><a class="wa" href="https://wa.me/919840899958?text=Hello%20MAKS%2C%20I%20would%20like%20to%20enquire%20about%20tuition." aria-label="Chat on WhatsApp">WhatsApp ↗</a>
</body>
</html>
