<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

// Optional: require login for setting appointments
// auth_require();
$user = auth_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Set Appointment - iQueue DLSP</title>
  <link rel="stylesheet" href="assets/css/landing.css" />
  <style>
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial,sans-serif;background:#0b2b22;color:#0A3C2E;}
    .appt-hero{position:relative;min-height:100vh;background:linear-gradient(180deg,#0b2b22,#0b2b22 40%,#0A3C2E 100%);}    
    .appt-bg{position:absolute;inset:0;background:url('assets/images/university-entrance.png') center/cover no-repeat;opacity:.2;mix-blend-mode:screen;pointer-events:none;}
    .appt-wrap{position:relative;z-index:1;max-width:1200px;margin:0 auto;padding:24px 20px 40px;}

    .appt-header{display:flex;align-items:center;justify-content:center;gap:16px;margin-bottom:10px;color:#f9f4df;text-align:left;}
    .appt-header-logo{width:70px;height:70px;border-radius:50%;background:url('assets/images/441281302_977585947490493_7271137553168216114_n.jpg') center/cover no-repeat;border:3px solid rgba(255,255,255,.88);box-shadow:0 6px 18px rgba(0,0,0,.35);flex-shrink:0;}
    .appt-title{font-family:"Playfair Display","Times New Roman",serif;font-size:32px;margin:0 0 2px;}
    .appt-sub{font-size:14px;opacity:.92;}

    .appt-card{margin-top:24px;background:#EEE7CA;border-radius:40px;border:2px solid #0A3C2E;box-shadow:0 20px 50px rgba(0,0,0,.45);padding:26px 34px;}
    .appt-card h2{font-family:"Playfair Display","Times New Roman",serif;font-size:28px;text-align:center;margin:0 0 4px;color:#1f332d;}
    .appt-card p.lead{font-size:13px;text-align:center;margin:0 0 16px;color:#32463e;}

    .appt-layout{display:grid;grid-template-columns:1.2fr .9fr;gap:26px;margin-top:10px;}
    @media(max-width:960px){.appt-layout{grid-template-columns:1fr;}}

    .fieldset-title{font-weight:800;font-size:15px;margin:4px 0 10px;color:#1f332d;}
    .field-group{margin-bottom:10px;}
    .field-label{font-size:12px;font-weight:700;color:#2b433b;margin-bottom:3px;}
    .field-input,.field-select,.field-text{width:100%;border-radius:999px;border:1px solid #0A3C2E;padding:8px 14px;font-size:13px;background:#cfe3d4;color:#20352e;box-shadow:0 4px 8px rgba(0,0,0,.18), inset 0 1px 0 rgba(255,255,255,.9);}   
    .field-text{border-radius:14px;resize:vertical;min-height:60px;}

    .side-panel-title{font-weight:800;font-size:15px;margin:4px 0 8px;color:#1f332d;text-align:left;}

    .cal-shell{background:#80928B;color:#edf5f1;border-radius:30px;padding:16px 18px;box-shadow:0 18px 38px rgba(0,0,0,.45);}
    .cal-head2{display:flex;align-items:center;justify-content:space-between;font-size:13px;font-weight:700;margin-bottom:10px;}
    .cal-head2 button{background:#0A3C2E;color:#fff;border:none;border-radius:999px;width:26px;height:26px;display:flex;align-items:center;justify-content:center;cursor:pointer;}
    .cal-month-label{padding:4px 10px;border-radius:999px;background:#d7e5da;color:#143328;}
    .cal-grid2{display:flex;flex-direction:column;gap:4px;font-size:12px;}
    .cal-week2{display:grid;grid-template-columns:repeat(7,1fr);gap:4px;}
    .cal-dow{opacity:.9;text-align:center;padding:2px 0;}
    .cal-day{background:#d5e3dd;border-radius:999px;text-align:center;padding:6px 0;border:1px solid transparent;cursor:pointer;}
    .cal-day.disabled{opacity:.3;cursor:not-allowed;background:transparent;border-style:dashed;}
    .cal-day.selected{background:#0A3C2E;color:#fff;border-color:#fff;}

    .time-row{display:flex;gap:14px;align-items:flex-end;margin-top:14px;justify-content:flex-end;}
    .time-row .field-select{min-width:150px;}

    .summary-box{margin-top:12px;padding:10px 12px;border-radius:16px;background:#f4eed2;border:1px solid #c6bfa4;font-size:12px;color:#2c4037;}
    .summary-box h4{margin:0 0 6px;font-size:13px;font-weight:800;}
    .summary-line{display:flex;justify-content:space-between;margin:2px 0;}
    .summary-label{font-weight:700;}

    .actions-row{margin-top:16px;display:flex;justify-content:flex-end;}
    .btn-main{background:#0D8A58;color:#fff;border:none;border-radius:999px;padding:10px 24px;font-weight:800;font-size:14px;cursor:pointer;box-shadow:0 10px 24px rgba(0,0,0,.35);}

    .success-modal{position:fixed;inset:0;background:rgba(0,0,0,.55);display:none;align-items:center;justify-content:center;z-index:40;}
    .success-card{background:#EEE7CA;border-radius:24px;border:2px solid #0A3C2E;box-shadow:0 18px 40px rgba(0,0,0,.6);padding:22px 24px;max-width:480px;width:90%;text-align:center;}
    .success-card h3{margin:0 0 8px;font-size:22px;font-family:"Playfair Display","Times New Roman",serif;color:#173128;}
    .ref-pill{display:inline-block;margin:6px 0 10px;padding:6px 14px;border-radius:999px;background:#cfe3d4;border:1px solid #0A3C2E;font-weight:800;}
    .success-note{font-size:12px;color:#304239;margin:4px 0;}
    .success-actions{margin-top:12px;display:flex;flex-wrap:wrap;gap:8px;justify-content:center;}
    .btn-ghost{background:#cfe3d4;color:#0A3C2E;border:2px solid #0A3C2E;border-radius:999px;padding:8px 16px;font-size:13px;font-weight:700;cursor:pointer;}
  </style>
</head>
<body>
  <section class="appt-hero">
    <div class="appt-bg"></div>
    <div class="appt-wrap">
      <div class="appt-header">
        <div class="appt-header-logo"></div>
        <div>
          <div class="appt-title">iQueue DLSP</div>
          <div class="appt-sub">Dalubhasaan ng Lungsod ng San Pablo Queuing System</div>
        </div>
      </div>

      <div class="appt-card">
        <h2>Set Your Appointment</h2>
        <p class="lead">Schedule your desired date, time, and transaction type for your registrar appointment.</p>
        <div class="appt-layout">
          <form id="apptForm">
            <div class="fieldset-title">User Information</div>
            <div class="field-group">
              <div class="field-label">Full Name</div>
              <input type="text" class="field-input" name="full_name" placeholder="Last Name, First Name M.I." required />
            </div>
            <div class="field-group">
              <div class="field-label">Student ID Number</div>
              <input type="text" class="field-input" name="student_id" placeholder="e.g. 23-00123 or N/A" />
            </div>
            <div class="field-group">
              <div class="field-label">Program / Year Level</div>
              <input type="text" class="field-input" name="program" placeholder="e.g. BSIT - 3rd year" />
            </div>
            <div class="field-group">
              <div class="field-label">Email Address</div>
              <input type="email" class="field-input" name="email" placeholder="Your email address" required />
            </div>

            <div class="fieldset-title" style="margin-top:8px;">Transaction Type</div>
            <div class="field-group">
              <div class="field-label">Your Purpose</div>
              <select class="field-select" name="transaction_type" required>
                <option value="">Select Transaction</option>
                <option>Document Request</option>
                <option>TOR</option>
                <option>Certificate of Enrollment</option>
                <option>Good Moral</option>
                <option>Authentication</option>
                <option>Other Registrar Services</option>
              </select>
            </div>
          </form>

          <div>
            <div class="side-panel-title">Schedule</div>
            <div class="cal-shell">
              <div class="cal-head2">
                <button type="button" id="calPrev">&#8249;</button>
                <div class="cal-month-label" id="calMonthLabel">Month 2025</div>
                <button type="button" id="calNext">&#8250;</button>
              </div>
              <div class="cal-grid2">
                <div class="cal-week2" id="calDow"></div>
                <div id="calWeeks"></div>
              </div>
            </div>

            <div class="time-row">
              <div class="field-group" style="margin:0;">
                <div class="field-label">Time</div>
                <select class="field-select" id="timeSlot" name="time_slot" form="apptForm" required>
                  <option value="">Select Time</option>
                  <option>09:00 AM</option>
                  <option>10:00 AM</option>
                  <option>11:00 AM</option>
                  <option>01:00 PM</option>
                  <option>02:00 PM</option>
                  <option>03:00 PM</option>
                </select>
              </div>
              <div class="actions-row" style="margin-top:0;">
                <button class="btn-main" type="button" id="submitBtn">Proceed</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="success-modal" id="successModal">
      <div class="success-card">
        <h3>Appointment Set!</h3>
        <div>Your reference number is:</div>
        <div class="ref-pill" id="refCode">APPT-0000</div>
        <div class="success-note">Please arrive on time and bring all required documents. You will still need to get a queue number upon arrival.</div>
        <div class="success-actions">
          <button class="btn-ghost" type="button" id="downloadSlipBtn">Download Appointment Slip</button>
          <button class="btn-ghost" type="button" onclick="window.location.href='home.php'">Back to Home</button>
        </div>
      </div>
    </div>
  </section>

  <script>
    const calMonthLabel = document.getElementById('calMonthLabel');
    const calWeeks = document.getElementById('calWeeks');
    const calDow = document.getElementById('calDow');
    const timeSlot = document.getElementById('timeSlot');
    const summaryDate = document.getElementById('summaryDate');
    const summaryTime = document.getElementById('summaryTime');
    const summaryTxn = document.getElementById('summaryTxn');
    const txnSelect = document.querySelector('select[name="transaction_type"]');
    const submitBtn = document.getElementById('submitBtn');
    const apptForm = document.getElementById('apptForm');
    const successModal = document.getElementById('successModal');
    const refCodeEl = document.getElementById('refCode');
    const downloadSlipBtn = document.getElementById('downloadSlipBtn');

    let currentMonth = new Date();
    let selectedDate = null;

    function initDow(){
      const days = ['Su','Mo','Tu','We','Th','Fr','Sa'];
      calDow.innerHTML = days.map(d=>`<div class="cal-dow">${d}</div>`).join('');
    }

    function buildCalendar(date){
      const year = date.getFullYear();
      const month = date.getMonth();
      const first = new Date(year, month, 1);
      const last = new Date(year, month+1, 0);
      const startDow = first.getDay();
      const daysInMonth = last.getDate();
      calMonthLabel.textContent = first.toLocaleString(undefined,{month:'short',year:'numeric'});
      const today = new Date();
      today.setHours(0,0,0,0);

      let html = '';
      let day = 1 - startDow;
      for (let w=0; w<6; w++){
        let row = '<div class="cal-week2">';
        for (let d=0; d<7; d++, day++){
          if (day < 1 || day > daysInMonth){
            row += `<div></div>`;
          } else {
            const thisDate = new Date(year, month, day);
            const ymd = thisDate.toISOString().slice(0,10);
            const isPast = thisDate < today;
            const sel = selectedDate && ymd === selectedDate ? ' selected' : '';
            const disabled = isPast ? ' disabled' : '';
            row += `<button type="button" class="cal-day${sel}${disabled}" data-date="${ymd}" ${isPast?'disabled':''}>${day}</button>`;
          }
        }
        row += '</div>';
        html += row;
      }
      calWeeks.innerHTML = html;
      calWeeks.querySelectorAll('.cal-day').forEach(btn=>{
        btn.addEventListener('click',()=>{
          if (btn.disabled) return;
          selectedDate = btn.dataset.date;
          calWeeks.querySelectorAll('.cal-day').forEach(b=>b.classList.remove('selected'));
          btn.classList.add('selected');
          summaryDate.textContent = selectedDate;
        });
      });
    }

    document.getElementById('calPrev').addEventListener('click',()=>{
      currentMonth.setMonth(currentMonth.getMonth()-1);
      buildCalendar(currentMonth);
    });
    document.getElementById('calNext').addEventListener('click',()=>{
      currentMonth.setMonth(currentMonth.getMonth()+1);
      buildCalendar(currentMonth);
    });

    timeSlot.addEventListener('change',()=>{
      summaryTime.textContent = timeSlot.value || '—';
    });
    txnSelect.addEventListener('change',()=>{
      summaryTxn.textContent = txnSelect.value || '—';
    });

    submitBtn.addEventListener('click', async ()=>{
      if (!apptForm.reportValidity()) return;
      if (!selectedDate){ alert('Please choose a date from the calendar.'); return; }
      if (!timeSlot.value){ alert('Please select a time slot.'); return; }

      const formData = new FormData(apptForm);
      formData.append('date', selectedDate);

      try{
        const res = await fetch('includes/appointment_api.php?action=create', { method:'POST', body:formData });
        const data = await res.json();
        if (!data.ok){ alert(data.error || 'Unable to set appointment.'); return; }
        const ref = data.ref || 'APPT-XXXX';
        window.location.href = 'appointment_confirm.php?ref='+encodeURIComponent(ref);
      }catch(e){
        alert('Network error while saving appointment.');
      }
    });

    downloadSlipBtn.addEventListener('click', ()=>{
      const ref = refCodeEl.textContent || '';
      window.open('includes/appointment_api.php?action=slip&ref='+encodeURIComponent(ref),'_blank');
    });

    initDow();
    buildCalendar(currentMonth);
  </script>
</body>
</html>
