<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>ICCT Colleges | Faculty Portal</title>
    <style>
        :root {
            --navy: #071427;
            --navy-2: #0d2140;
            --panel: rgba(8, 18, 34, 0.82);
            --line: rgba(255, 255, 255, 0.12);
            --text: #f4f7fb;
            --muted: rgba(244, 247, 251, 0.74);
            --gold: #f6b73c;
            --gold-soft: rgba(246, 183, 60, 0.14);
            --cyan: #67d8ff;
            --shadow: 0 32px 90px rgba(0, 0, 0, 0.46);
            --success: #4ade80;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        html,
        body {
            min-height: 100%;
        }

        body {
            margin: 0;
            color: var(--text);
            font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
            background:
                radial-gradient(circle at 14% 16%, rgba(103, 216, 255, 0.16), transparent 28%),
                radial-gradient(circle at 86% 18%, rgba(246, 183, 60, 0.18), transparent 30%),
                linear-gradient(160deg, var(--navy) 0%, var(--navy-2) 54%, #07111e 100%);
            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            border-radius: 999px;
            pointer-events: none;
            filter: blur(20px);
            opacity: 0.9;
        }

        body::before {
            width: 280px;
            height: 280px;
            left: -100px;
            top: -80px;
            background: rgba(103, 216, 255, 0.12);
        }

        body::after {
            width: 340px;
            height: 340px;
            right: -120px;
            bottom: -120px;
            background: rgba(246, 183, 60, 0.12);
        }

        .page {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 28px;
            position: relative;
        }

        .shell {
            width: min(1220px, 100%);
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 24px;
            align-items: stretch;
            animation: rise 700ms ease-out both;
        }

        .panel {
            border: 1px solid var(--line);
            border-radius: 30px;
            background: linear-gradient(180deg, rgba(12, 24, 45, 0.92), rgba(7, 14, 26, 0.88));
            box-shadow: var(--shadow);
            backdrop-filter: blur(20px);
            position: relative;
            overflow: hidden;
        }

        .hero {
            padding: 34px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 700px;
        }

        .hero::before,
        .auth::before {
            content: "";
            position: absolute;
            inset: 18px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            pointer-events: none;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            position: relative;
            z-index: 1;
        }

        .brand-mark {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: linear-gradient(145deg, #ffd670 0%, var(--gold) 100%);
            color: #081324;
            font-weight: 900;
            letter-spacing: 0.08em;
            box-shadow: 0 18px 36px rgba(246, 183, 60, 0.28);
        }

        .brand-copy small {
            display: block;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.2em;
            font-size: 0.76rem;
        }

        .brand-copy h1 {
            margin: 4px 0 0;
            font-size: clamp(1.5rem, 2vw, 2.1rem);
            line-height: 1.08;
        }

        .hero-main {
            position: relative;
            z-index: 1;
            margin-top: 44px;
            max-width: 590px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: rgba(244, 247, 251, 0.92);
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-size: 0.78rem;
        }

        .hero h2 {
            margin: 18px 0 14px;
            font-size: clamp(2.5rem, 4.2vw, 4.6rem);
            line-height: 0.95;
            letter-spacing: -0.055em;
        }

        .hero p {
            margin: 0;
            max-width: 56ch;
            color: var(--muted);
            line-height: 1.78;
            font-size: 1.02rem;
        }

        .hero-footer {
            margin-top: 36px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            position: relative;
            z-index: 1;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: var(--muted);
        }

        .auth {
            padding: 30px;
            min-height: 700px;
        }

        .auth-top {
            position: relative;
            z-index: 1;
            margin-bottom: 20px;
        }

        .auth-top h3 {
            margin: 10px 0 8px;
            font-size: 1.9rem;
            letter-spacing: -0.04em;
        }

        .auth-top p {
            margin: 0;
            color: var(--muted);
            line-height: 1.6;
        }

        .tab-bar {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            padding: 6px;
            margin-bottom: 20px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .tab-btn {
            border: 0;
            min-height: 48px;
            border-radius: 14px;
            background: transparent;
            color: var(--muted);
            font: inherit;
            font-weight: 700;
            letter-spacing: 0.02em;
            cursor: pointer;
            transition: transform 160ms ease, background 160ms ease, color 160ms ease, box-shadow 160ms ease;
        }

        .tab-btn:hover,
        .tab-btn:focus-visible {
            outline: none;
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
        }

        .tab-btn.active {
            color: #081324;
            background: linear-gradient(135deg, #ffe08b 0%, var(--gold) 100%);
            box-shadow: 0 16px 32px rgba(246, 183, 60, 0.2);
        }

        .panel-view {
            position: relative;
            z-index: 1;
            min-height: 540px;
        }

        .view {
            position: absolute;
            inset: 0;
            opacity: 0;
            transform: translateY(10px);
            pointer-events: none;
            transition: opacity 220ms ease, transform 220ms ease;
        }

        .view.active {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .section-title {
            margin: 0 0 16px;
            font-size: 1.08rem;
            color: rgba(244, 247, 251, 0.92);
        }

        .note-card {
            margin-bottom: 18px;
            padding: 16px;
            border-radius: 18px;
            background: rgba(103, 216, 255, 0.08);
            border: 1px solid rgba(103, 216, 255, 0.18);
            color: rgba(244, 247, 251, 0.84);
            line-height: 1.6;
        }

        .note-card strong {
            display: block;
            margin-bottom: 3px;
            color: #fff;
        }

        form {
            display: grid;
            gap: 14px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .field {
            display: grid;
            gap: 9px;
        }

        label {
            font-size: 0.92rem;
            color: rgba(244, 247, 251, 0.88);
        }

        .input-wrap {
            position: relative;
        }

        .icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(244, 247, 251, 0.46);
            pointer-events: none;
        }

        input,
        textarea {
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.04);
            color: var(--text);
            border-radius: 16px;
            padding: 15px 16px 15px 46px;
            font-size: 1rem;
            outline: none;
            transition: border-color 150ms ease, box-shadow 150ms ease, background 150ms ease, transform 150ms ease;
        }

        textarea {
            min-height: 112px;
            resize: vertical;
            padding-left: 16px;
        }

        input::placeholder,
        textarea::placeholder {
            color: rgba(244, 247, 251, 0.34);
        }

        input:focus,
        textarea:focus {
            border-color: rgba(103, 216, 255, 0.64);
            box-shadow: 0 0 0 4px rgba(103, 216, 255, 0.12);
            background: rgba(255, 255, 255, 0.06);
        }

        .inline-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .check {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--muted);
            font-size: 0.94rem;
        }

        .check input {
            width: 16px;
            height: 16px;
            accent-color: var(--gold);
        }

        .link {
            color: #d8f4ff;
            text-decoration: none;
            font-size: 0.94rem;
        }

        .link:hover {
            color: #fff;
            text-decoration: underline;
        }

        .btn {
            width: 100%;
            border: 0;
            border-radius: 16px;
            padding: 15px 18px;
            color: #081324;
            font-size: 1rem;
            font-weight: 900;
            letter-spacing: 0.02em;
            cursor: pointer;
            background: linear-gradient(135deg, #ffe08b 0%, var(--gold) 100%);
            box-shadow: 0 18px 34px rgba(246, 183, 60, 0.22);
            transition: transform 160ms ease, box-shadow 160ms ease, filter 160ms ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.03);
            box-shadow: 0 22px 40px rgba(246, 183, 60, 0.28);
        }

        .btn.secondary {
            background: rgba(255, 255, 255, 0.04);
            color: var(--text);
            box-shadow: none;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .support {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            color: var(--muted);
            line-height: 1.6;
            font-size: 0.94rem;
        }

        .support strong {
            color: var(--text);
        }

        .footer-note {
            margin-top: 16px;
            text-align: center;
            color: rgba(244, 247, 251, 0.5);
            font-size: 0.83rem;
        }

        .login-actions,
        .register-actions {
            display: grid;
            gap: 12px;
            margin-top: 6px;
        }

        .register-block {
            display: grid;
            gap: 16px;
        }

        .visible {
            display: block;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        @keyframes rise {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 980px) {
            .shell {
                grid-template-columns: 1fr;
            }

            .hero,
            .auth {
                min-height: auto;
            }

            .panel-view {
                min-height: 620px;
            }
        }

        @media (max-width: 720px) {
            .page {
                padding: 14px;
            }

            .hero,
            .auth {
                padding: 22px;
                border-radius: 22px;
            }

            .hero h2 {
                font-size: 2.3rem;
            }

            .stats,
            .grid-2,
            .grid-3 {
                grid-template-columns: 1fr;
            }

            .panel-view {
                min-height: 760px;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="shell" aria-label="ICCT Colleges faculty portal">
            <aside class="panel hero">
                <div class="brand">
                    <div class="brand-mark">ICCT</div>
                    <div class="brand-copy">
                        <small>ICCT Colleges</small>
                        <h1>Faculty Access Portal</h1>
                    </div>
                </div>

                <div class="hero-main">
                    <div class="eyebrow">Instructor login and registration</div>
                    <h2>Secure access designed for the ICCT faculty workflow.</h2>
                    <p>
                        A clean academic portal concept for professors, coordinators, and faculty staff to sign in,
                        create accounts, and manage institutional access in one polished interface.
                    </p>

                </div>

                <div class="hero-footer">
                    <span class="pill">Academic portal</span>
                    <span class="pill">ICCT theme</span>
                    <span class="pill">Static HTML, CSS, JS</span>
                </div>
            </aside>

            <section class="panel auth">
                <div class="auth-top">
                    <div class="eyebrow">Faculty Access</div>
                    <h3>Welcome back, professor.</h3>
                    <p>Switch between login and registration using the tabs below.</p>
                </div>

                <div class="tab-bar" role="tablist" aria-label="Login and registration tabs">
                    <button class="tab-btn active" type="button" id="tabLogin" role="tab" aria-selected="true" aria-controls="viewLogin">Login</button>
                    <button class="tab-btn" type="button" id="tabRegister" role="tab" aria-selected="false" aria-controls="viewRegister">Register</button>
                </div>

                <div class="panel-view">
                    <section class="view active" id="viewLogin" role="tabpanel" aria-labelledby="tabLogin">
                        <h4 class="section-title">Sign In</h4>
                        <form>
                            <div class="field">
                                <label for="loginUser">Professor ID or ICCT Email</label>
                                <div class="input-wrap">
                                    <span class="icon">@</span>
                                    <input id="loginUser" type="text" placeholder="prof.jdelacruz@icct.edu.ph">
                                </div>
                            </div>

                            <div class="field">
                                <label for="loginPass">Password</label>
                                <div class="input-wrap">
                                    <span class="icon">*</span>
                                    <input id="loginPass" type="password" placeholder="Enter your password">
                                </div>
                            </div>

                            <div class="inline-row">
                                <label class="check">
                                    <input type="checkbox">
                                    Remember me on this device
                                </label>
                                <a class="link" href="#">Forgot password?</a>
                            </div>

                            <div class="login-actions">
                                <button class="btn" type="submit">Sign In to Faculty Portal</button>
                                <button class="btn secondary" type="button" id="goRegister">Create a new faculty account</button>
                            </div>
                        </form>
                    </section>

                    <section class="view" id="viewRegister" role="tabpanel" aria-labelledby="tabRegister" hidden>
                        <h4 class="section-title">Register</h4>
                        <div class="note-card">
                            <strong>Faculty enrollment</strong>
                            Create a verified ICCT teaching profile for new instructors, part-time lecturers, and
                            academic staff.
                        </div>

                        <form class="register-block">
                            <div class="grid-2">
                                <div class="field">
                                    <label for="firstName">First Name</label>
                                    <div class="input-wrap">
                                        <span class="icon">A</span>
                                        <input id="firstName" type="text" placeholder="Juan">
                                    </div>
                                </div>

                                <div class="field">
                                    <label for="lastName">Last Name</label>
                                    <div class="input-wrap">
                                        <span class="icon">A</span>
                                        <input id="lastName" type="text" placeholder="Dela Cruz">
                                    </div>
                                </div>
                            </div>

                            <div class="grid-3">
                                <div class="field">
                                    <label for="birthDate">Birth Date</label>
                                    <div class="input-wrap">
                                        <span class="icon">D</span>
                                        <input id="birthDate" type="text" placeholder="MM / DD / YYYY">
                                    </div>
                                </div>

                                <div class="field">
                                    <label for="department">Department</label>
                                    <div class="input-wrap">
                                        <span class="icon">#</span>
                                        <input id="department" type="text" placeholder="College of Computer Studies">
                                    </div>
                                </div>

                                <div class="field">
                                    <label for="campus">Campus</label>
                                    <div class="input-wrap">
                                        <span class="icon">C</span>
                                        <input id="campus" type="text" placeholder="Cainta Campus">
                                    </div>
                                </div>
                            </div>

                            <div class="field">
                                <label for="emailAddress">ICCT Email</label>
                                <div class="input-wrap">
                                    <span class="icon">@</span>
                                    <input id="emailAddress" type="email" placeholder="prof.jdelacruz@icct.edu.ph">
                                </div>
                            </div>

                            <div class="grid-2">
                                <div class="field">
                                    <label for="professorId">Professor ID</label>
                                    <div class="input-wrap">
                                        <span class="icon">#</span>
                                        <input id="professorId" type="text" placeholder="ICCT-PRF-0001">
                                    </div>
                                </div>

                                <div class="field">
                                    <label for="phoneNumber">Mobile Number</label>
                                    <div class="input-wrap">
                                        <span class="icon">+</span>
                                        <input id="phoneNumber" type="text" placeholder="09XX XXX XXXX">
                                    </div>
                                </div>
                            </div>

                            <div class="field">
                                <label for="homeAddress">Home Address</label>
                                <textarea id="homeAddress" placeholder="House No., Street, Barangay, City, Province"></textarea>
                            </div>

                            <div class="grid-2">
                                <div class="field">
                                    <label for="regPassword">Create Password</label>
                                    <div class="input-wrap">
                                        <span class="icon">*</span>
                                        <input id="regPassword" type="password" placeholder="Create a strong password">
                                    </div>
                                </div>

                                <div class="field">
                                    <label for="confirmPassword">Confirm Password</label>
                                    <div class="input-wrap">
                                        <span class="icon">*</span>
                                        <input id="confirmPassword" type="password" placeholder="Re-enter your password">
                                    </div>
                                </div>
                            </div>

                            <div class="inline-row">
                                <label class="check">
                                    <input type="checkbox">
                                    I agree to the ICCT faculty portal terms and privacy policy
                                </label>
                            </div>

                            <div class="register-actions">
                                <button class="btn" type="submit">Create Faculty Account</button>
                                <button class="btn secondary" type="button" id="goLogin">Already registered? Back to login</button>
                            </div>
                        </form>
                    </section>
                </div>

                <div class="support">
                    <strong>Need access?</strong> Contact the ICT office or the ICCT registrar to activate your faculty
                    profile and connect it to the official system.
                </div>

                <div class="footer-note">ICCT Colleges Faculty Portal Concept</div>
            </section>
        </section>
    </main>

    <script>
        const tabLogin = document.getElementById('tabLogin');
        const tabRegister = document.getElementById('tabRegister');
        const viewLogin = document.getElementById('viewLogin');
        const viewRegister = document.getElementById('viewRegister');
        const goRegister = document.getElementById('goRegister');
        const goLogin = document.getElementById('goLogin');

        function setActiveView(viewName) {
            const showingLogin = viewName === 'login';

            tabLogin.classList.toggle('active', showingLogin);
            tabRegister.classList.toggle('active', !showingLogin);
            tabLogin.setAttribute('aria-selected', showingLogin ? 'true' : 'false');
            tabRegister.setAttribute('aria-selected', showingLogin ? 'false' : 'true');

            viewLogin.classList.toggle('active', showingLogin);
            viewRegister.classList.toggle('active', !showingLogin);
            viewLogin.hidden = !showingLogin;
            viewRegister.hidden = showingLogin;

            const target = showingLogin ? viewLogin : viewRegister;
            target.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        tabLogin.addEventListener('click', () => setActiveView('login'));
        tabRegister.addEventListener('click', () => setActiveView('register'));
        goRegister.addEventListener('click', () => setActiveView('register'));
        goLogin.addEventListener('click', () => setActiveView('login'));
    </script>
</body>
</html>
