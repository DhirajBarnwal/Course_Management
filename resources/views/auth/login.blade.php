<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Course Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* ─── CSS Variables for Light/Dark ─── */
        :root {
            --bg-body: #f4f6f9;
            --bg-page: #fff;
            --bg-left: #0b1f3a;
            --bg-left-card: #1a3a5c;
            --text-hero: #e8f0f8;
            --text-hero-sub: #4a7a9b;
            --text-feature: #c0d8f0;
            --text-feature-sub: #3a6a8a;
            --border-left: #1a3a5c;
            --bg-right: #fff;
            --text-title: #1e293b;
            --text-sub: #6b7280;
            --bg-switcher: #f3f4f6;
            --bg-switcher-active: #0b1f3a;
            --text-switcher-active: #7ab3e0;
            --border-input: #d1d5db;
            --border-input-focus: #185FA5;
            --bg-input-focus: rgba(24,95,165,0.1);
            --bg-session: #E6F1FB;
            --border-session: #185FA5;
            --bg-badge: #EAF3DE;
            --text-badge: #27500A;
            --btn-bg: #0b1f3a;
            --btn-text: #fff;
            --link-color: #185FA5;
            --error-bg: #fee2e2;
            --error-border: #fca5a5;
            --error-text: #dc2626;
            --success-bg: #dcfce7;
            --success-border: #86efac;
            --success-text: #16a34a;
            --shadow-page: rgba(0,0,0,0.08);
            --deco-1: #1a3a5c;
            --deco-2: #0d2d4d;
            --deco-3: #163354;
        }

        [data-theme="dark"] {
            --bg-body: #0f172a;
            --bg-page: #1e293b;
            --bg-left: #020617;
            --bg-left-card: #0f172a;
            --text-hero: #f1f5f9;
            --text-hero-sub: #64748b;
            --text-feature: #cbd5e1;
            --text-feature-sub: #475569;
            --border-left: #1e293b;
            --bg-right: #1e293b;
            --text-title: #f1f5f9;
            --text-sub: #94a3b8;
            --bg-switcher: #0f172a;
            --bg-switcher-active: #3b82f6;
            --text-switcher-active: #fff;
            --border-input: #334155;
            --border-input-focus: #3b82f6;
            --bg-input-focus: rgba(59,130,246,0.1);
            --bg-session: #1e293b;
            --border-session: #3b82f6;
            --bg-badge: #1e293b;
            --text-badge: #86efac;
            --btn-bg: #3b82f6;
            --btn-text: #fff;
            --link-color: #60a5fa;
            --error-bg: #450a0a;
            --error-border: #7f1d1d;
            --error-text: #fca5a5;
            --success-bg: #14532d;
            --success-border: #166534;
            --success-text: #86efac;
            --shadow-page: rgba(0,0,0,0.3);
            --deco-1: #1e293b;
            --deco-2: #0f172a;
            --deco-3: #1e293b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--bg-body);
            padding: 30px;
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.3s ease;
        }

        .theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 100;
            background: var(--bg-page);
            border: 1px solid var(--border-input);
            border-radius: 50px;
            padding: 8px 16px;
            cursor: pointer;
            font-size: 13px;
            color: var(--text-title);
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px var(--shadow-page);
        }

        .theme-toggle:hover {
            transform: scale(1.05);
        }

        .page {
            min-height: 620px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid var(--border-input);
            background: var(--bg-page);
            box-shadow: 0 10px 25px var(--shadow-page);
            transition: all 0.3s ease;
            max-width: 1100px;
            width: 100%;
        }

        .left {
            background: var(--bg-left);
            padding: 0;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            transition: background 0.3s ease;
        }

        .left-top-bar {
            padding: 2rem 2.5rem 0;
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 2;
        }

        .seal {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--bg-left-card);
            border: 1.5px solid #2a5a8c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .uni-name {
            display: flex;
            flex-direction: column;
        }

        .uni-name span:first-child {
            font-family: 'Cormorant Garamond', serif;
            font-size: 15px;
            font-weight: 600;
            color: var(--text-hero);
            letter-spacing: 0.04em;
        }

        .uni-name span:last-child {
            font-size: 11px;
            color: #5a8ab0;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .hero-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2rem 2.5rem;
            position: relative;
            z-index: 2;
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--bg-left-card);
            border: 1px solid #2a5a8c;
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 11px;
            color: #7ab3e0;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
            width: fit-content;
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 38px;
            font-weight: 500;
            color: var(--text-hero);
            line-height: 1.2;
            margin-bottom: 1.25rem;
        }

        .hero-title em {
            color: #7ab3e0;
        }

        .hero-desc {
            font-size: 13px;
            color: var(--text-hero-sub);
            line-height: 1.8;
            max-width: 320px;
            margin-bottom: 2.5rem;
        }

        .features {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .feature-row {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .feature-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--bg-left-card);
            border: 1px solid #2a5a8c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .feature-text strong {
            font-size: 13px;
            color: var(--text-feature);
        }

        .feature-text span {
            font-size: 11px;
            color: var(--text-feature-sub);
        }

        .left-bottom {
            padding: 1.5rem 2.5rem;
            border-top: 1px solid var(--border-left);
            display: flex;
            gap: 2rem;
        }

        .stat-n {
            font-family: 'Cormorant Garamond', serif;
            font-size: 22px;
            font-weight: 600;
            color: var(--text-hero);
        }

        .stat-l {
            font-size: 11px;
            color: var(--text-feature-sub);
            text-transform: uppercase;
        }

        .deco-circle {
            position: absolute;
            border-radius: 50%;
        }

        .deco-1 {
            width: 280px;
            height: 280px;
            top: -100px;
            right: -80px;
            background: var(--deco-1);
            opacity: 0.5;
        }

        .deco-2 {
            width: 180px;
            height: 180px;
            bottom: 60px;
            right: -40px;
            background: var(--deco-2);
            opacity: 0.8;
        }

        .deco-3 {
            width: 90px;
            height: 90px;
            top: 45%;
            left: -30px;
            background: var(--deco-3);
            opacity: 0.6;
        }

        .right {
            background: var(--bg-right);
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            transition: background 0.3s ease;
        }

        .role-switcher {
            display: flex;
            gap: 4px;
            background: var(--bg-switcher);
            border-radius: 10px;
            padding: 4px;
            margin-bottom: 2rem;
            transition: background 0.3s ease;
        }

        .role-btn {
            flex: 1;
            padding: 10px 5px;
            border: none;
            border-radius: 7px;
            background: transparent;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.2s;
            color: var(--text-sub);
        }

        .role-btn.active {
            background: var(--bg-switcher-active);
            color: var(--text-switcher-active);
        }

        .session-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--bg-badge);
            border-radius: 6px;
            padding: 4px 10px;
            font-size: 11px;
            color: var(--text-badge);
            margin-bottom: 1.5rem;
            width: fit-content;
        }

        .form-head {
            margin-bottom: 1.75rem;
        }

        .form-head h2 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 26px;
            margin-bottom: 5px;
            color: var(--text-title);
            transition: color 0.3s ease;
        }

        .form-head p {
            font-size: 13px;
            color: var(--text-sub);
            transition: color 0.3s ease;
        }

        .fgroup {
            margin-bottom: 1rem;
        }

        .flabel {
            margin-bottom: 6px;
        }

        .flabel span {
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
            color: var(--text-sub);
            transition: color 0.3s ease;
        }

        .finput {
            width: 100%;
            height: 44px;
            border: 1px solid var(--border-input);
            border-radius: 10px;
            padding: 0 12px;
            font-size: 14px;
            transition: 0.2s;
            background: var(--bg-page);
            color: var(--text-title);
        }

        .finput:focus {
            outline: none;
            border-color: var(--border-input-focus);
            box-shadow: 0 0 0 3px var(--bg-input-focus);
        }

        .finput::placeholder {
            color: var(--text-sub);
            opacity: 0.6;
        }

        .btn-submit {
            width: 100%;
            height: 46px;
            background: var(--btn-bg);
            color: var(--btn-text);
            border: none;
            border-radius: 10px;
            font-size: 14px;
            cursor: pointer;
            margin-bottom: 1rem;
            transition: 0.2s;
            font-weight: 500;
        }

        .btn-submit:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .help-row {
            text-align: center;
            font-size: 12px;
        }

        .help-row a {
            color: var(--link-color);
            text-decoration: none;
        }

        .help-row a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 0.8rem 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .alert-error {
            background: var(--error-bg);
            border: 1px solid var(--error-border);
            color: var(--error-text);
        }

        .alert-success {
            background: var(--success-bg);
            border: 1px solid var(--success-border);
            color: var(--success-text);
        }

        /* Responsive */
        @media (max-width: 768px) {
            body { padding: 10px; }
            .page { grid-template-columns: 1fr; }
            .left { display: none; }
            .theme-toggle { top: 10px; right: 10px; }
        }
    </style>
</head>
<body>

    <!-- Dark/Light Mode Toggle -->
    <button class="theme-toggle" onclick="toggleTheme()" id="themeBtn">
        <span id="themeIcon">🌙</span>
        <span id="themeText">Dark</span>
    </button>

    <div class="page">

        <!-- LEFT SIDE -->
        <div class="left">
            <div class="deco-circle deco-1"></div>
            <div class="deco-circle deco-2"></div>
            <div class="deco-circle deco-3"></div>

            <div class="left-top-bar">
                <div class="seal">🎓</div>
                <div class="uni-name">
                    <span>Course Management</span>
                    <span>System · Laravel + MongoDB</span>
                </div>
            </div>

            <div class="hero-area">
                <div class="hero-tag">
                    📚 Academic Portal 2025–26
                </div>
                <h1 class="hero-title">
                    Manage your <em>courses,</em> your way.
                </h1>
                <p class="hero-desc">
                    A unified platform for students, faculty, and administrators to manage courses, enrollments, materials, and academic records.
                </p>

                <div class="features">
                    <div class="feature-row">
                        <div class="feature-icon">📅</div>
                        <div class="feature-text">
                            <strong>Course scheduling & enrollment</strong><br>
                            <span>Browse, request, and manage courses</span>
                        </div>
                    </div>
                    <div class="feature-row">
                        <div class="feature-icon">📊</div>
                        <div class="feature-text">
                            <strong>Grade & performance tracking</strong><br>
                            <span>Real-time results and transcripts</span>
                        </div>
                    </div>
                    <div class="feature-row">
                        <div class="feature-icon">📁</div>
                        <div class="feature-text">
                            <strong>Resource & material access</strong><br>
                            <span>Lecture notes, assignments, and uploads</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="left-bottom">
                <div>
                    <div class="stat-n" id="statTeachers">0</div>
                    <div class="stat-l">Teachers</div>
                </div>
                <div>
                    <div class="stat-n" id="statStudents">0</div>
                    <div class="stat-l">Students</div>
                </div>
                <div>
                    <div class="stat-n" id="statCourses">0</div>
                    <div class="stat-l">Courses</div>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE -->
        <div class="right">

            <div class="role-switcher">
                <button class="role-btn" onclick="switchRole('student', this)" id="btnStudent">Student</button>
                <button class="role-btn" onclick="switchRole('teacher', this)" id="btnTeacher">Teacher</button>
                <button class="role-btn active" onclick="switchRole('admin', this)" id="btnAdmin">Admin</button>
            </div>

            <div class="session-badge">
                🟢 System Active · Session 2025–26
            </div>

            <div class="form-head">
                <h2 id="formTitle">Admin Sign In</h2>
                <p id="formSub">Access the administration panel.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                @csrf

                <div class="fgroup">
                    <div class="flabel">
                        <span id="idLabel">Email Address</span>
                    </div>
                    <input 
                        type="text" 
                        name="login_id" 
                        id="idField"
                        class="finput" 
                        value="{{ old('login_id') }}"
                        placeholder="admin@cms.com"
                        required>
                </div>

                <div class="fgroup">
                    <div class="flabel">
                        <span>Password</span>
                    </div>
                    <input 
                        type="password" 
                        name="password" 
                        class="finput" 
                        placeholder="Enter your password"
                        required>
                </div>

                <button type="submit" class="btn-submit" id="submitBtn">
                    Sign In To Portal
                </button>

            </form>

            <div class="help-row">
                <a href="#">Forgot Password?</a> · 
                <span style="color: var(--text-sub);">Contact Admin</span>
            </div>

        </div>
    </div>

    <script>
        // ─── Role Config ───
        const roles = {
            student: {
                title: 'Student Sign In',
                sub: 'Access your academic dashboard.',
                label: 'Registration ID',
                placeholder: 'e.g. SABC123DEF',
                btnText: 'Sign In As Student'
            },
            teacher: {
                title: 'Teacher Sign In',
                sub: 'Access your teaching portal.',
                label: 'Teacher ID',
                placeholder: 'e.g. TABC123DEF',
                btnText: 'Sign In As Teacher'
            },
            admin: {
                title: 'Admin Sign In',
                sub: 'Access the administration panel.',
                label: 'Email Address',
                placeholder: 'admin@cms.com',
                btnText: 'Sign In To Portal'
            }
        };

        let currentRole = 'admin';

        function switchRole(role, el) {
            currentRole = role;
            
            // Update buttons
            document.querySelectorAll('.role-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            el.classList.add('active');

            // Update text
            document.getElementById('formTitle').innerText = roles[role].title;
            document.getElementById('formSub').innerText = roles[role].sub;
            document.getElementById('idLabel').innerText = roles[role].label;
            document.getElementById('idField').placeholder = roles[role].placeholder;
            document.getElementById('submitBtn').innerText = roles[role].btnText;

            // Update input type
            const idField = document.getElementById('idField');
            if (role === 'admin') {
                idField.type = 'email';
            } else {
                idField.type = 'text';
            }

            // Clear any error
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(a => a.style.display = 'none');
        }

        // ─── Dark/Light Mode ───
        function toggleTheme() {
            const html = document.documentElement;
            const current = html.getAttribute('data-theme');
            const next = current === 'light' ? 'dark' : 'light';
            
            html.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            
            updateThemeBtn(next);
        }

        function updateThemeBtn(theme) {
            const icon = document.getElementById('themeIcon');
            const text = document.getElementById('themeText');
            
            if (theme === 'dark') {
                icon.innerText = '☀️';
                text.innerText = 'Light';
            } else {
                icon.innerText = '🌙';
                text.innerText = 'Dark';
            }
        }

        // Load saved theme
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
        updateThemeBtn(savedTheme);

        // ─── Load Stats ───
        async function loadStats() {
            try {
                // These would come from API in real app
                // For now, static or you can fetch from a route
                document.getElementById('statTeachers').innerText = '...';
                document.getElementById('statStudents').innerText = '...';
                document.getElementById('statCourses').innerText = '...';
            } catch(e) {
                console.log('Stats load failed');
            }
        }
        loadStats();

        // ─── Auto-select role from old input ───
        window.addEventListener('load', () => {
            const oldValue = document.getElementById('idField').value;
            if (oldValue) {
                if (oldValue.includes('@')) {
                    switchRole('admin', document.getElementById('btnAdmin'));
                } else if (oldValue.toUpperCase().startsWith('T')) {
                    switchRole('teacher', document.getElementById('btnTeacher'));
                } else if (oldValue.toUpperCase().startsWith('S')) {
                    switchRole('student', document.getElementById('btnStudent'));
                }
            }
        });
    </script>

</body>
</html>