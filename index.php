<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ghana.gov Staff Digital Readiness Survey — NITA</title>
<style>
  :root {
    --green:   #21a652;
    --green-d: #187a3e;
    --green-l: #e8f7ef;
    --green-m: #c2ebd4;
    --red:     #e51a2a;
    --yellow:  #fdc918;
    --black:   #231f1f;
    --grey1:   #f5f5f5;
    --grey2:   #e8e8e8;
    --grey3:   #b0b0b0;
    --muted:   #6b6565;
    --white:   #ffffff;
    --radius:  8px;
    --shadow:  0 2px 12px rgba(35,31,31,0.10);
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Cambria', Georgia, serif;
    background: #f0f4f1;
    color: var(--black);
    font-size: 15px;
    line-height: 1.7;
    min-height: 100vh;
  }

  /* ── HEADER ─────────────────────────────────────────────── */
  .site-header {
    background: var(--green);
    padding: 0;
    box-shadow: 0 3px 12px rgba(33,166,82,0.25);
  }
  .header-top {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 14px 32px;
    border-bottom: 4px solid var(--yellow);
  }
  .logo-box {
    background: #fff;
    border-radius: 6px;
    padding: 6px 12px;
    flex-shrink: 0;
  }
  .logo-box img { height: 50px; width: auto; display: block; }
  .header-text h1 {
    font-size: 18px;
    font-weight: 700;
    color: #fff;
    line-height: 1.25;
  }
  .header-text p {
    font-size: 12px;
    color: var(--green-m);
    margin-top: 3px;
  }
  .header-meta {
    background: var(--green-d);
    padding: 8px 32px;
    display: flex;
    gap: 32px;
    flex-wrap: wrap;
  }
  .header-meta span { font-size: 11px; color: var(--green-m); }
  .header-meta strong { color: var(--yellow); }

  /* ── PROGRESS BAR ───────────────────────────────────────── */
  .progress-wrapper {
    background: var(--green-d);
    padding: 12px 32px 14px;
  }
  .progress-label {
    font-size: 11px;
    color: var(--green-m);
    margin-bottom: 6px;
    display: flex;
    justify-content: space-between;
  }
  .progress-track {
    background: rgba(255,255,255,0.2);
    border-radius: 4px;
    height: 6px;
  }
  .progress-bar {
    background: var(--yellow);
    height: 6px;
    border-radius: 4px;
    transition: width 0.4s ease;
    width: 0%;
  }

  /* ── LAYOUT ─────────────────────────────────────────────── */
  .container {
    max-width: 760px;
    margin: 0 auto;
    padding: 28px 16px 60px;
  }

  /* ── SECTION BLOCKS ─────────────────────────────────────── */
  .section {
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    margin-bottom: 24px;
    overflow: hidden;
  }
  .section-header {
    background: var(--green);
    color: #fff;
    padding: 14px 22px;
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .section-header .sec-icon {
    background: var(--yellow);
    color: var(--black);
    font-weight: 900;
    font-size: 12px;
    padding: 3px 10px;
    border-radius: 12px;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .section-header h2 {
    font-size: 15px;
    font-weight: 700;
    line-height: 1.3;
  }
  .section-body { padding: 22px; }

  /* ── INTRO BANNER ───────────────────────────────────────── */
  .intro-banner {
    background: var(--green-l);
    border-left: 5px solid var(--green);
    border-radius: 0 var(--radius) var(--radius) 0;
    padding: 16px 20px;
    margin-bottom: 22px;
    font-size: 13.5px;
    color: var(--black);
  }
  .intro-banner strong { color: var(--green-d); }
  .intro-banner ul { margin: 8px 0 0 18px; }
  .intro-banner ul li { margin-bottom: 4px; }

  /* ── FORM FIELDS ─────────────────────────────────────────── */
  .field { margin-bottom: 18px; }
  .field label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: var(--green-d);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 6px;
  }
  .field input[type=text],
  .field input[type=email],
  .field select {
    width: 100%;
    border: 1.5px solid var(--grey2);
    border-radius: var(--radius);
    padding: 10px 14px;
    font-size: 14px;
    font-family: 'Cambria', Georgia, serif;
    color: var(--black);
    background: var(--white);
    transition: border 0.2s;
    appearance: none;
  }
  .field input:focus,
  .field select:focus {
    outline: none;
    border-color: var(--green);
    box-shadow: 0 0 0 3px rgba(33,166,82,0.14);
  }
  .field .hint {
    font-size: 11px;
    color: var(--muted);
    margin-top: 5px;
    font-style: italic;
  }
  .req { color: var(--red); }
  .form-grid {
    display: grid;
    gap: 16px;
    grid-template-columns: 1fr 1fr;
  }
  @media(max-width: 560px){ .form-grid { grid-template-columns: 1fr; } }

  /* ── RATING SCALE ────────────────────────────────────────── */
  .rating-item {
    background: var(--grey1);
    border-radius: var(--radius);
    padding: 16px 18px;
    margin-bottom: 12px;
    border: 1.5px solid transparent;
    transition: border 0.2s, background 0.2s;
  }
  .rating-item.answered {
    background: var(--green-l);
    border-color: var(--green-m);
  }
  .rating-stmt {
    font-size: 14px;
    color: var(--black);
    margin-bottom: 12px;
    line-height: 1.5;
  }
  .rating-stmt .q-num {
    display: inline-block;
    background: var(--green);
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    text-align: center;
    line-height: 22px;
    margin-right: 8px;
    flex-shrink: 0;
  }
  .scale-row {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
  }
  .scale-label {
    font-size: 10px;
    color: var(--muted);
    white-space: nowrap;
  }
  .scale-opts {
    display: flex;
    gap: 8px;
    flex: 1;
    justify-content: center;
  }
  .scale-opt { text-align: center; }
  .scale-opt input[type=radio] { display: none; }
  .scale-opt label {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border: 2px solid var(--grey3);
    border-radius: 50%;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    color: var(--muted);
    transition: all 0.18s;
    text-transform: none;
    letter-spacing: 0;
  }
  .scale-opt input[type=radio]:checked + label {
    background: var(--green);
    border-color: var(--green);
    color: #fff;
    transform: scale(1.1);
    box-shadow: 0 2px 8px rgba(33,166,82,0.3);
  }
  .scale-anchor {
    font-size: 10px;
    color: var(--muted);
    display: block;
    margin-top: 3px;
    line-height: 1.2;
    max-width: 42px;
    text-align: center;
  }

  /* ── OPEN QUESTION ───────────────────────────────────────── */
  .open-q {
    background: var(--grey1);
    border-radius: var(--radius);
    padding: 16px 18px;
    margin-bottom: 12px;
    border: 1.5px solid transparent;
    transition: border 0.2s;
  }
  .open-q:focus-within { border-color: var(--green); background: var(--green-l); }
  .open-q .q-label {
    font-size: 14px;
    color: var(--black);
    margin-bottom: 10px;
    line-height: 1.5;
    display: flex;
    gap: 10px;
    align-items: flex-start;
  }
  .open-q textarea {
    width: 100%;
    border: 1.5px solid var(--grey2);
    border-radius: 6px;
    padding: 10px 12px;
    font-size: 13px;
    font-family: 'Cambria', Georgia, serif;
    color: var(--black);
    resize: vertical;
    min-height: 72px;
    transition: border 0.2s;
  }
  .open-q textarea:focus {
    outline: none;
    border-color: var(--green);
    box-shadow: 0 0 0 3px rgba(33,166,82,0.12);
  }

  /* ── CHECKBOX OPTIONS ────────────────────────────────────── */
  .check-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-top: 8px;
  }
  @media(max-width:500px){ .check-grid { grid-template-columns: 1fr; } }
  .check-opt {
    display: flex;
    align-items: center;
    gap: 10px;
    background: var(--grey1);
    border: 1.5px solid var(--grey2);
    border-radius: 6px;
    padding: 10px 14px;
    cursor: pointer;
    transition: all 0.18s;
    font-size: 13px;
  }
  .check-opt:hover { border-color: var(--green); background: var(--green-l); }
  .check-opt input[type=checkbox] {
    width: 18px; height: 18px;
    accent-color: var(--green);
    flex-shrink: 0;
    cursor: pointer;
  }

  /* ── SUBMIT SECTION ──────────────────────────────────────── */
  .submit-section {
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 28px 22px;
    text-align: center;
    margin-bottom: 24px;
  }
  .submit-section p {
    font-size: 13px;
    color: var(--muted);
    margin-bottom: 18px;
    line-height: 1.6;
  }
  .btn-submit {
    background: var(--green);
    color: #fff;
    border: none;
    border-radius: var(--radius);
    padding: 14px 40px;
    font-size: 16px;
    font-weight: 700;
    font-family: 'Cambria', Georgia, serif;
    cursor: pointer;
    transition: background 0.2s, transform 0.1s;
    box-shadow: 0 3px 10px rgba(33,166,82,0.3);
  }
  .btn-submit:hover { background: var(--green-d); transform: translateY(-1px); }
  .btn-submit:active { transform: translateY(0); }

  /* ── SUCCESS SCREEN ──────────────────────────────────────── */
  #success-screen {
    display: none;
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 48px 32px;
    text-align: center;
  }
  .success-icon {
    font-size: 64px;
    margin-bottom: 16px;
  }
  #success-screen h2 {
    font-size: 24px;
    color: var(--green);
    margin-bottom: 10px;
  }
  #success-screen p {
    font-size: 14px;
    color: var(--muted);
    max-width: 440px;
    margin: 0 auto;
    line-height: 1.7;
  }

  /* ── ERROR ───────────────────────────────────────────────── */
  .error-msg {
    display: none;
    background: #fdeaea;
    border: 1.5px solid var(--red);
    border-radius: 6px;
    padding: 12px 16px;
    font-size: 13px;
    color: var(--red);
    margin-bottom: 16px;
    text-align: left;
  }

  /* ── FOOTER ──────────────────────────────────────────────── */
  footer {
    text-align: center;
    padding: 24px 16px;
    font-size: 11px;
    color: var(--grey3);
    border-top: 1px solid var(--grey2);
    margin-top: 12px;
  }

  /* ── CONFIDENTIALITY STRIP ───────────────────────────────── */
  .conf-strip {
    background: var(--yellow);
    color: var(--black);
    font-size: 11px;
    font-weight: 700;
    text-align: center;
    padding: 6px 16px;
    letter-spacing: 0.3px;
  }

  /* ── SECTION INTRO TEXT ──────────────────────────────────── */
  .sec-intro {
    font-size: 13px;
    color: var(--muted);
    margin-bottom: 18px;
    line-height: 1.6;
    border-bottom: 1px solid var(--grey2);
    padding-bottom: 14px;
  }
</style>
</head>
<body>

<!-- HEADER -->
<header class="site-header">
  <div class="header-top">
    <div class="logo-box">
      <img src="data:image/png;base64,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" alt="NITA Ghana" onerror="this.style.display='none';this.parentNode.innerHTML='<span style=\'font-size:20px;font-weight:900;color:#21a652;letter-spacing:1px;\'>NITA</span>'">
    </div>
    <div class="header-text">
      <h1>Ghana Digital Service Platform — Ghana.gov Revamp</h1>
      <p>National Information Technology Agency (NITA) | Change Management Programme</p>
    </div>
  </div>
  <div class="header-meta">
    <span><strong>Survey:</strong> C3 — Service Delivery Staff Digital Readiness</span>
    <span><strong>Programme:</strong> GDSP / GDAP PCU / World Bank</span>
    <span><strong>Confidential:</strong> Responses are anonymous</span>
  </div>
  <div class="progress-wrapper">
    <div class="progress-label">
      <span>Survey completion</span>
      <span id="pct-label">0%</span>
    </div>
    <div class="progress-track">
      <div class="progress-bar" id="progress-bar"></div>
    </div>
  </div>
</header>

<div class="conf-strip">
  OFFICIAL USE — This survey is being conducted by the National Information Technology Agency (NITA) as part of the Ghana.gov Revamp Change Management Programme.
  Your responses are anonymous and confidential.
</div>

<div class="container">
<form id="survey-form" novalidate>

<!-- ── SECTION A: RESPONDENT PROFILE ─────────────────────── -->
<div class="section">
  <div class="section-header">
    <span class="sec-icon">Section A</span>
    <h2>Respondent Profile</h2>
  </div>
  <div class="section-body">
    <div class="sec-intro">
      Please provide a few details about yourself to help us understand your context.
      You do <strong>not</strong> need to provide your name. This section is for profiling purposes only.
    </div>

    <div class="form-grid">
      <div class="field">
        <label>Your Institution / MDA <span class="req">*</span></label>
        <select id="mda" required onchange="updateProgress()">
          <option value="">-- Select your institution --</option>
          <option>Ghana Revenue Authority (GRA)</option>
          <option>Electricity Company of Ghana (ECG)</option>
          <option>Ghana Water Company Ltd. (GWCL)</option>
          <option>Ghana Health Service (GHS)</option>
          <option>Social Security and National Insurance Trust (SSNIT)</option>
          <option>Environmental Protection Authority (EPA)</option>
          <option>Passport Services / Immigration Service</option>
          <option>Driver and Vehicle Licensing Authority (DVLA)</option>
          <option>Office of the Registrar of Companies (ORC)</option>
          <option>Births and Deaths Registry (BDR)</option>
        </select>
      </div>
      <div class="field">
        <label>Your Department / Unit <span class="req">*</span></label>
        <select id="dept" required onchange="updateProgress()">
          <option value="">-- Select --</option>
          <option>Service Delivery / Front Office</option>
          <option>Finance and Accounts</option>
          <option>Administration</option>
          <option>ICT / Digital Services</option>
          <option>Legal / Compliance</option>
          <option>Human Resources</option>
          <option>Operations</option>
          <option>Other</option>
        </select>
      </div>
      <div class="field">
        <label>Your Role Level <span class="req">*</span></label>
        <select id="role" required onchange="updateProgress()">
          <option value="">-- Select --</option>
          <option>Director / Deputy Director</option>
          <option>Manager / Head of Unit</option>
          <option>Senior Officer / Principal Officer</option>
          <option>Officer / Assistant Officer</option>
          <option>Clerical / Administrative Staff</option>
          <option>National Service / Contract Staff</option>
        </select>
      </div>
      <div class="field">
        <label>Years of Service in this Institution</label>
        <select id="years" onchange="updateProgress()">
          <option value="">-- Select --</option>
          <option>Less than 1 year</option>
          <option>1 - 3 years</option>
          <option>4 - 7 years</option>
          <option>8 - 15 years</option>
          <option>More than 15 years</option>
        </select>
      </div>
    </div>

    <div class="field">
      <label>Do you currently use a computer or digital device as part of your daily work? <span class="req">*</span></label>
      <select id="uses-computer" required onchange="updateProgress()">
        <option value="">-- Select --</option>
        <option>Yes, every day</option>
        <option>Yes, several times a week</option>
        <option>Occasionally</option>
        <option>Rarely</option>
        <option>No, my work does not require one</option>
      </select>
    </div>
  </div>
</div>

<!-- ── SECTION B: DIGITAL SKILLS ─────────────────────────── -->
<div class="section">
  <div class="section-header">
    <span class="sec-icon">Section B</span>
    <h2>Digital Skills Self-Assessment</h2>
  </div>
  <div class="section-body">
    <div class="sec-intro">
      Please rate your own ability for each of the following skills. Be honest — there are no right or wrong answers.
      <br><strong>Scale: 1 = Not able at all &nbsp; 2 = Struggle &nbsp; 3 = Manage with help &nbsp; 4 = Confident &nbsp; 5 = Very skilled</strong>
    </div>

    <!-- B1 -->
    <div class="rating-item" id="ri-b1">
      <div class="rating-stmt"><span class="q-num">B1</span> Using a computer, tablet, or smartphone for work tasks</div>
      <div class="scale-row">
        <span class="scale-label">Not able</span>
        <div class="scale-opts" id="b1-opts"></div>
        <span class="scale-label">Very skilled</span>
      </div>
    </div>

    <!-- B2 -->
    <div class="rating-item" id="ri-b2">
      <div class="rating-stmt"><span class="q-num">B2</span> Using the internet to search for information or complete official tasks</div>
      <div class="scale-row">
        <span class="scale-label">Not able</span>
        <div class="scale-opts" id="b2-opts"></div>
        <span class="scale-label">Very skilled</span>
      </div>
    </div>

    <!-- B3 -->
    <div class="rating-item" id="ri-b3">
      <div class="rating-stmt"><span class="q-num">B3</span> Completing and submitting online forms or applications</div>
      <div class="scale-row">
        <span class="scale-label">Not able</span>
        <div class="scale-opts" id="b3-opts"></div>
        <span class="scale-label">Very skilled</span>
      </div>
    </div>

    <!-- B4 -->
    <div class="rating-item" id="ri-b4">
      <div class="rating-stmt"><span class="q-num">B4</span> Using email for official communications at work</div>
      <div class="scale-row">
        <span class="scale-label">Not able</span>
        <div class="scale-opts" id="b4-opts"></div>
        <span class="scale-label">Very skilled</span>
      </div>
    </div>

    <!-- B5 -->
    <div class="rating-item" id="ri-b5">
      <div class="rating-stmt"><span class="q-num">B5</span> Using government platforms, databases, or internal management systems</div>
      <div class="scale-row">
        <span class="scale-label">Not able</span>
        <div class="scale-opts" id="b5-opts"></div>
        <span class="scale-label">Very skilled</span>
      </div>
    </div>

    <!-- B6 -->
    <div class="rating-item" id="ri-b6">
      <div class="rating-stmt"><span class="q-num">B6</span> Learning to use new software or a digital platform with minimal training</div>
      <div class="scale-row">
        <span class="scale-label">Not able</span>
        <div class="scale-opts" id="b6-opts"></div>
        <span class="scale-label">Very skilled</span>
      </div>
    </div>

    <!-- B7 -->
    <div class="rating-item" id="ri-b7">
      <div class="rating-stmt"><span class="q-num">B7</span> Helping a citizen or colleague complete an online transaction or form</div>
      <div class="scale-row">
        <span class="scale-label">Not able</span>
        <div class="scale-opts" id="b7-opts"></div>
        <span class="scale-label">Very skilled</span>
      </div>
    </div>
  </div>
</div>

<!-- ── SECTION C: ATTITUDE TO CHANGE ─────────────────────── -->
<div class="section">
  <div class="section-header">
    <span class="sec-icon">Section C</span>
    <h2>Attitude to the Ghana.gov Change</h2>
  </div>
  <div class="section-body">
    <div class="sec-intro">
      The following statements are about the move of government services to the Ghana.gov platform.
      Please indicate how strongly you agree or disagree with each statement.
      <br><strong>Scale: 1 = Strongly Disagree &nbsp; 2 = Disagree &nbsp; 3 = Neutral &nbsp; 4 = Agree &nbsp; 5 = Strongly Agree</strong>
    </div>

    <!-- C1 -->
    <div class="rating-item" id="ri-c1">
      <div class="rating-stmt"><span class="q-num">C1</span> Moving services online will make it easier for citizens to access them</div>
      <div class="scale-row">
        <span class="scale-label">Strongly<br>Disagree</span>
        <div class="scale-opts" id="c1-opts"></div>
        <span class="scale-label">Strongly<br>Agree</span>
      </div>
    </div>

    <!-- C2 -->
    <div class="rating-item" id="ri-c2">
      <div class="rating-stmt"><span class="q-num">C2</span> I am comfortable learning to use a new digital platform for my work</div>
      <div class="scale-row">
        <span class="scale-label">Strongly<br>Disagree</span>
        <div class="scale-opts" id="c2-opts"></div>
        <span class="scale-label">Strongly<br>Agree</span>
      </div>
    </div>

    <!-- C3 -->
    <div class="rating-item" id="ri-c3">
      <div class="rating-stmt"><span class="q-num">C3</span> I believe Ghana.gov will improve how we deliver services to the public</div>
      <div class="scale-row">
        <span class="scale-label">Strongly<br>Disagree</span>
        <div class="scale-opts" id="c3-opts"></div>
        <span class="scale-label">Strongly<br>Agree</span>
      </div>
    </div>

    <!-- C4 -->
    <div class="rating-item" id="ri-c4">
      <div class="rating-stmt"><span class="q-num">C4</span> I am worried that digital services will negatively affect my job or role</div>
      <div class="scale-row">
        <span class="scale-label">Strongly<br>Disagree</span>
        <div class="scale-opts" id="c4-opts"></div>
        <span class="scale-label">Strongly<br>Agree</span>
      </div>
    </div>

    <!-- C5 -->
    <div class="rating-item" id="ri-c5">
      <div class="rating-stmt"><span class="q-num">C5</span> I have been adequately informed about Ghana.gov and what it means for my role</div>
      <div class="scale-row">
        <span class="scale-label">Strongly<br>Disagree</span>
        <div class="scale-opts" id="c5-opts"></div>
        <span class="scale-label">Strongly<br>Agree</span>
      </div>
    </div>

    <!-- C6 -->
    <div class="rating-item" id="ri-c6">
      <div class="rating-stmt"><span class="q-num">C6</span> Leadership in my institution is committed to making this digital change succeed</div>
      <div class="scale-row">
        <span class="scale-label">Strongly<br>Disagree</span>
        <div class="scale-opts" id="c6-opts"></div>
        <span class="scale-label">Strongly<br>Agree</span>
      </div>
    </div>

    <!-- C7 -->
    <div class="rating-item" id="ri-c7">
      <div class="rating-stmt"><span class="q-num">C7</span> I would feel more confident about the change if I received proper training before go-live</div>
      <div class="scale-row">
        <span class="scale-label">Strongly<br>Disagree</span>
        <div class="scale-opts" id="c7-opts"></div>
        <span class="scale-label">Strongly<br>Agree</span>
      </div>
    </div>
  </div>
</div>

<!-- ── SECTION D: CONCERNS AND SUPPORT ───────────────────── -->
<div class="section">
  <div class="section-header">
    <span class="sec-icon">Section D</span>
    <h2>Your Concerns and Support Needs</h2>
  </div>
  <div class="section-body">
    <div class="sec-intro">
      Your honest views here will directly shape the support and training that NITA designs for your institution.
    </div>

    <!-- D1: Main concern -->
    <div class="open-q" id="oq-d1">
      <div class="q-label"><span class="q-num" style="display:inline-flex;background:var(--green);color:#fff;font-size:10px;font-weight:700;width:22px;height:22px;border-radius:50%;align-items:center;justify-content:center;flex-shrink:0;">D1</span>
        What is your biggest concern or worry about the move to Ghana.gov? (Write freely — one or two sentences is fine)
      </div>
      <textarea id="d1" placeholder="e.g. I am worried about whether there will be enough training before we go live..." oninput="updateProgress()"></textarea>
    </div>

    <!-- D2: Support needed -->
    <div class="open-q" id="oq-d2">
      <div class="q-label"><span class="q-num" style="display:inline-flex;background:var(--green);color:#fff;font-size:10px;font-weight:700;width:22px;height:22px;border-radius:50%;align-items:center;justify-content:center;flex-shrink:0;">D2</span>
        What would help you feel more confident and ready for this change? What support do you most need?
      </div>
      <textarea id="d2" placeholder="e.g. Hands-on training sessions, a help desk to call, clear guidance documents in simple language..." oninput="updateProgress()"></textarea>
    </div>

    <!-- D3: Training preference -->
    <div class="field">
      <label>D3 &mdash; What is your preferred training format? (select all that apply)</label>
      <div class="check-grid" id="training-pref">
        <label class="check-opt"><input type="checkbox" value="Classroom (in-person group training)" onchange="updateProgress()"> Classroom (in-person group training)</label>
        <label class="check-opt"><input type="checkbox" value="One-on-one coaching / mentoring" onchange="updateProgress()"> One-on-one coaching / mentoring</label>
        <label class="check-opt"><input type="checkbox" value="Online / self-paced e-learning" onchange="updateProgress()"> Online / self-paced e-learning</label>
        <label class="check-opt"><input type="checkbox" value="Short instructional videos" onchange="updateProgress()"> Short instructional videos (YouTube / WhatsApp)</label>
        <label class="check-opt"><input type="checkbox" value="Printed quick-reference guides" onchange="updateProgress()"> Printed quick-reference guides</label>
        <label class="check-opt"><input type="checkbox" value="On-the-job support during go-live" onchange="updateProgress()"> On-the-job support during go-live</label>
      </div>
    </div>

    <!-- D4: When to train -->
    <div class="field">
      <label>D4 &mdash; When would you prefer to receive training?</label>
      <select id="train-when" onchange="updateProgress()">
        <option value="">-- Select --</option>
        <option>As soon as possible (before any changes are made)</option>
        <option>About 1 month before Ghana.gov goes live in my institution</option>
        <option>About 2 weeks before go-live</option>
        <option>During go-live (real-time on-the-job support)</option>
        <option>After go-live, once I can see what I am dealing with</option>
      </select>
    </div>

    <!-- D5: Overall readiness -->
    <div class="rating-item" id="ri-d5">
      <div class="rating-stmt">
        <span class="q-num">D5</span>
        On a scale of 1 to 5, how ready do you personally feel for the move to Ghana.gov right now?
      </div>
      <div class="scale-row">
        <span class="scale-label">Not ready<br>at all</span>
        <div class="scale-opts" id="d5-opts"></div>
        <span class="scale-label">Completely<br>ready</span>
      </div>
      <p class="hint" style="margin-top:10px;font-size:11px;color:var(--muted);">1 = Not ready at all &nbsp; 3 = Somewhat ready &nbsp; 5 = Completely ready</p>
    </div>
  </div>
</div>

<!-- ── SECTION E: OPTIONAL ────────────────────────────────── -->
<div class="section">
  <div class="section-header">
    <span class="sec-icon">Section E</span>
    <h2>Any Other Comments? (Optional)</h2>
  </div>
  <div class="section-body">
    <div class="open-q">
      <div class="q-label" style="display:block;margin-bottom:10px;font-size:14px;">
        Is there anything else you would like NITA or your institution's leadership to know about your experience, your readiness, or what you need?
      </div>
      <textarea id="other" rows="4" placeholder="Any other thoughts or suggestions are welcome here..." oninput="updateProgress()"></textarea>
    </div>
  </div>
</div>

<!-- ── SUBMIT ──────────────────────────────────────────────── -->
<div class="submit-section">
  <p>
    Thank you for taking the time to complete this survey. Your responses are anonymous and will only be used
    to help NITA and your institution design the right support and training for the Ghana.gov rollout.
    <br><strong>Please click Submit when you are done.</strong>
  </p>
  <div class="error-msg" id="error-msg">
    Please complete all required fields before submitting (marked with a red asterisk and highlighted below).
  </div>
  <button type="button" class="btn-submit" onclick="submitSurvey()">Submit My Responses</button>
</div>

</form>

<!-- SUCCESS SCREEN -->
<div id="success-screen">
  <div class="success-icon">✅</div>
  <h2>Thank You!</h2>
  <p>
    Your responses have been recorded successfully.<br><br>
    NITA appreciates your participation in this survey. Your input will directly shape the training and support
    delivered to staff across Ghana.gov Phase 1 institutions.<br><br>
    <strong>You may now close this window.</strong>
  </p>
</div>

</div><!-- /container -->

<footer>
  National Information Technology Agency (NITA) | Ghana Digital Service Platform — Ghana.gov Revamp |
  Readiness Assessment &amp; Change Implementation Lead: Francis Dziwornu Komla Kusorgbor |
  NITA/GDSP/CM/C3-SURVEY/2025
</footer>

<script>
// ── BUILD RATING SCALES ────────────────────────────────────
const SCALES = ['b1','b2','b3','b4','b5','b6','b7','c1','c2','c3','c4','c5','c6','c7','d5'];

SCALES.forEach(id => {
  const container = document.getElementById(id + '-opts');
  if (!container) return;
  [1,2,3,4,5].forEach(n => {
    const div = document.createElement('div');
    div.className = 'scale-opt';
    div.innerHTML = `
      <input type="radio" name="${id}" id="${id}-${n}" value="${n}" onchange="markAnswered('${id}');updateProgress()">
      <label for="${id}-${n}">${n}</label>`;
    container.appendChild(div);
  });
});

function markAnswered(id) {
  const ri = document.getElementById('ri-' + id);
  if (ri) ri.classList.add('answered');
}

// ── PROGRESS ───────────────────────────────────────────────
const REQUIRED_IDS = ['mda','dept','role','uses-computer'];
const SCALE_REQUIRED = ['b1','b2','b3','b4','b5','b6','b7','c1','c2','c3','c4','c5','c6','c7','d5'];
const TOTAL_TRACKABLE = REQUIRED_IDS.length + SCALE_REQUIRED.length + 2; // +2 for D1, D2

function updateProgress() {
  let done = 0;
  REQUIRED_IDS.forEach(id => { if (document.getElementById(id)?.value) done++; });
  SCALE_REQUIRED.forEach(id => { if (document.querySelector(`input[name="${id}"]:checked`)) done++; });
  if (document.getElementById('d1')?.value.trim().length > 3) done++;
  if (document.getElementById('d2')?.value.trim().length > 3) done++;
  const pct = Math.round((done / TOTAL_TRACKABLE) * 100);
  document.getElementById('progress-bar').style.width = pct + '%';
  document.getElementById('pct-label').textContent = pct + '%';
}

// ── SUBMIT ─────────────────────────────────────────────────
function submitSurvey() {
  // Validate required fields
  const missing = [];
  REQUIRED_IDS.forEach(id => { if (!document.getElementById(id)?.value) missing.push(id); });
  SCALE_REQUIRED.slice(0,7).forEach(id => { // B section required
    if (!document.querySelector(`input[name="${id}"]:checked`)) missing.push(id);
  });

  if (missing.length > 0) {
    document.getElementById('error-msg').style.display = 'block';
    // Highlight missing
    missing.forEach(id => {
      const el = document.getElementById(id) || document.getElementById('ri-' + id);
      if (el) {
        el.style.border = '2px solid #e51a2a';
        el.style.borderRadius = '8px';
        el.scrollIntoView({behavior:'smooth', block:'center'});
      }
    });
    return;
  }

  // Collect all data
  const data = {
    timestamp: new Date().toISOString(),
    mda: document.getElementById('mda').value,
    dept: document.getElementById('dept').value,
    role: document.getElementById('role').value,
    years: document.getElementById('years').value,
    usesComputer: document.getElementById('uses-computer').value,
    skills: {},
    attitudes: {},
    concerns: document.getElementById('d1').value,
    supportNeeds: document.getElementById('d2').value,
    trainingPrefs: [...document.querySelectorAll('#training-pref input:checked')].map(x => x.value),
    trainWhen: document.getElementById('train-when').value,
    readinessScore: document.querySelector('input[name="d5"]:checked')?.value || null,
    otherComments: document.getElementById('other').value,
  };

  ['b1','b2','b3','b4','b5','b6','b7'].forEach(id => {
    data.skills[id] = document.querySelector(`input[name="${id}"]:checked`)?.value || null;
  });
  ['c1','c2','c3','c4','c5','c6','c7'].forEach(id => {
    data.attitudes[id] = document.querySelector(`input[name="${id}"]:checked`)?.value || null;
  });

// Convert gathered data object into FormData for PHP
  const formData = new FormData();
  formData.append('mda', data.mda);
  formData.append('dept', data.dept);
  formData.append('role', data.role);
  formData.append('years', data.years);
  formData.append('usesComputer', data.usesComputer);
  
  Object.keys(data.skills).forEach(k => formData.append(k, data.skills[k]));
  Object.keys(data.attitudes).forEach(k => formData.append(k, data.attitudes[k]));
  
  formData.append('concerns', data.concerns);
  formData.append('supportNeeds', data.supportNeeds);
  if (data.trainingPrefs) {
    data.trainingPrefs.forEach(val => formData.append('trainingPrefs[]', val));
  }
  formData.append('trainWhen', data.trainWhen);
  formData.append('readinessScore', data.readinessScore);
  formData.append('otherComments', data.otherComments);

  // Send to MySQL via submit.php
  fetch('submit.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(result => {
    if (result.status === 'success') {
      document.getElementById('survey-form').style.display = 'none';
      document.getElementById('success-screen').style.display = 'block';
      document.getElementById('success-screen').scrollIntoView({behavior:'smooth'});
    } else {
      alert("Error saving response: " + result.message);
    }
  })
  .catch(err => {
    console.error(err);
    alert("Could not connect to database server.");
  });
}

// Init progress
updateProgress();
</script>
</body>
</html>
