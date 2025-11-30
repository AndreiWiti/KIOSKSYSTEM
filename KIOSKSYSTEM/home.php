<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>DLSP Registrar – Home</title>
  <link rel="icon" type="image/jpeg" href="favicon.php" />
  <link rel="stylesheet" href="assets/css/landing.css" />
</head>
<body>
  <header class="topbar">
    <div class="container">
      <div class="topbar-row">
        <div class="brand-left">
          <div class="logo"></div>
          <div class="brand-text">
            <div class="brand-name">DALUBHASAAN NG LUNGSOD NG SAN PABLO</div>
            <div class="brand-sub">QUEUING SYSTEM</div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-grid">
      <div class="hero-copy">
        <div class="eyebrow">Welcome to  iQueue DLSP!</div>
        <h1>Fast. Organized. Hassle-free.</h1>
        <p>Get a queue number in seconds and track live updates.
           No more long lines, just a smooth registrar experience.</p>
        <div class="hero-ctas">
          <a class="btn primary" href="index.php">Set Appointment</a>
          <a class="btn ghost" href="display.php" target="_blank">How to Use</a>
          <a class="btn ghost" href="display.php" target="_blank">Get Queue Number</a>
        </div>
      </div>
      <div class="hero-card">
        <div class="calendar">
          <div class="cal-head">
            <span>November 2025</span>
            <span class="dots">•••</span>
          </div>
          <div class="cal-grid">
            <?php
            $days = ["S","M","T","W","T","F","S"];
            echo '<div class="cal-week">'.implode('', array_map(fn($d)=>"<div class='dow'>$d</div>",$days)).'</div>';
            for ($w=0;$w<5;$w++){
              echo '<div class="cal-week">';
              for ($d=1;$d<=7;$d++){
                echo "<div class='d'>".(($w*7+$d)%30 ?: 30)."</div>";
              }
              echo '</div>';
            }
            ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="how">
    <div class="container">
      <h2>How to use?</h2>
      <div class="how-grid">
        <div class="how-card">
          <h3>When on-site:</h3>
          <ol>
            <li>Go to <strong>Queue Number Kiosk</strong>.</li>
            <li>Input your details.</li>
            <li>Choose your <strong>Purpose</strong>.</li>
            <li>Press <strong>Proceed</strong> to get your ticket.</li>
            <li>Wait for your number to be called.</li>
            <li>Proceed to the window on your ticket.</li>
          </ol>
        </div>
        <div class="how-card">
          <h3>When off-site:</h3>
          <ol>
            <li>Check the <strong>Queueboard</strong> online.</li>
            <li>Monitor real-time progress and ETA.</li>
            <li>Arrive when close to your number.</li>
            <li>Proceed to the assigned window.</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="why">
    <div class="why-bg"></div>
    <div class="container">
      <h2>Why use DLSP Queuing System?</h2>
      <div class="why-card">
        <ul class="checks">
          <li>No more long lines. Come only when it’s your turn.</li>
          <li>Real-time updates via the display.</li>
          <li>Easy and convenient using your phone or kiosk.</li>
          <li>User‑friendly interface designed for DLSP students and staff.</li>
          <li>Organized service flow and faster processing.</li>
        </ul>
      </div>
    </div>
  </section>

  <section class="who">
    <div class="container">
      <h2>Who is it for?</h2>
      <div class="chips">
        <span class="chip">DLSP students</span>
        <span class="chip">Parents/guardians assisting students</span>
        <span class="chip">Alumni requesting documents</span>
        <span class="chip">Registrar staff managing transactions</span>
      </div>
    </div>
  </section>

  <section class="goal">
    <div class="goal-bg"></div>
    <div class="container">
      <div class="goal-card">
        <h2>OUR GOAL</h2>
        <p>To provide a modern, efficient, and reliable queuing experience
           powered by live tracking and intuitive workflows—helping the DLSP
           Registrar operations serve you better.</p>
      </div>
    </div>
  </section>

  <footer class="sitefoot">
    <div class="container">
      <div>© <?php echo date('Y'); ?> DLSP Registrar</div>
      <div class="foot-links">
        <a href="index.php">Get Queue</a>
        <a href="display.php" target="_blank">Queueboard</a>
        <a href="login.php">Admin</a>
      </div>
    </div>
  </footer>
  <script>
    (function(){
      const links = document.querySelectorAll('.hero-ctas a');
      links.forEach(a => {
        const label = (a.textContent || '').trim().toLowerCase();
        if (label.includes('set appointment')) {
          a.removeAttribute('target');
          a.setAttribute('href', 'set_appointment.php');
        } else if (label.includes('how to use')) {
          a.removeAttribute('target');
          a.setAttribute('href', '#');
          a.addEventListener('click', function(e){
            const sec = document.querySelector('.how');
            if (sec){ e.preventDefault(); sec.scrollIntoView({behavior:'smooth'}); }
          });
        } else if (label.includes('get queue number')) {
          a.removeAttribute('target');
          a.setAttribute('href', 'index.php');
        }
      });
    })();
  </script>
</body>
</html>
