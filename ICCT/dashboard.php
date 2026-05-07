<?php
$facultyName = "Prof. Jenesis Lance Aquino";
$department = "School of Information Technology";
$today = date("l, F j, Y");

$stats = [
    ["label" => "Classes Today", "value" => 4, "delta" => "+1 from yesterday"],
    ["label" => "Pending Submissions", "value" => 27, "delta" => "8 due this week"],
    ["label" => "Advisory Students", "value" => 35, "delta" => "2 new advisees"],
    ["label" => "Attendance Rate", "value" => "96%", "delta" => "Above target"],
];

$announcements = [
    ["title" => "Midterm Grade Review", "details" => "Submit all midterm grades before Friday, 5:00 PM.", "tag" => "Important"],
    ["title" => "Faculty Development Seminar", "details" => "Join the seminar on Outcome-Based Education this Saturday.", "tag" => "Event"],
    ["title" => "Room Transfer Notice", "details" => "IT-302 will use Lab 4 for the next two sessions.", "tag" => "Update"],
];

$classSchedule = [
    ["time" => "8:00 AM", "subject" => "Web Systems", "section" => "BSIT-3A", "room" => "Lab 2"],
    ["time" => "10:00 AM", "subject" => "Database Management", "section" => "BSIT-2C", "room" => "Room 408"],
    ["time" => "1:00 PM", "subject" => "Programming 2", "section" => "BSIT-1B", "room" => "Room 305"],
    ["time" => "3:00 PM", "subject" => "Capstone Consultation", "section" => "BSIT-4A", "room" => "Faculty Hub"],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ICCT Colleges | Faculty Dashboard</title>
    <style>
        :root {
            --bg-1: #071427;
            --bg-2: #0d2140;
            --panel: rgba(8, 18, 34, 0.88);
            --line: rgba(255, 255, 255, 0.12);
            --text: #f4f7fb;
            --muted: rgba(244, 247, 251, 0.72);
            --gold: #f6b73c;
            --cyan: #67d8ff;
            --ok: #4ade80;
            --warning: #f59e0b;
            --danger: #f87171;
            --shadow: 0 24px 60px rgba(0, 0, 0, 0.38);
            --radius-lg: 24px;
            --radius-md: 16px;
            --radius-sm: 12px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            color: var(--text);
            font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
            background:
                radial-gradient(circle at 15% 12%, rgba(103, 216, 255, 0.15), transparent 28%),
                radial-gradient(circle at 86% 16%, rgba(246, 183, 60, 0.15), transparent 30%),
                linear-gradient(160deg, var(--bg-1) 0%, var(--bg-2) 55%, #07111f 100%);
        }

        .dashboard {
            max-width: 1240px;
            margin: 0 auto;
            padding: 24px;
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 18px;
        }

        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            backdrop-filter: blur(14px);
        }

        .sidebar {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 18px;
            min-height: calc(100vh - 48px);
            position: sticky;
            top: 24px;
        }

        .brand {
            padding: 14px;
            border-radius: var(--radius-md);
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .brand-badge {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 999px;
            background: rgba(246, 183, 60, 0.16);
            color: #ffd670;
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 0.03em;
        }

        .brand h1 {
            margin: 10px 0 4px;
            font-size: 1.15rem;
        }

        .brand p {
            margin: 0;
            color: var(--muted);
            line-height: 1.5;
            font-size: 0.9rem;
        }

        .menu {
            display: grid;
            gap: 8px;
        }

        .menu a {
            text-decoration: none;
            color: var(--muted);
            padding: 11px 12px;
            border-radius: var(--radius-sm);
            border: 1px solid transparent;
            transition: all 180ms ease;
            font-weight: 600;
        }

        .menu a:hover,
        .menu a.active {
            color: #fff;
            border-color: rgba(103, 216, 255, 0.34);
            background: rgba(103, 216, 255, 0.1);
        }

        .logout {
            margin-top: auto;
            text-align: center;
            display: inline-block;
            text-decoration: none;
            color: #0b1a30;
            font-weight: 700;
            padding: 12px;
            border-radius: var(--radius-sm);
            background: linear-gradient(135deg, #ffe08b 0%, var(--gold) 100%);
        }

        .content {
            display: grid;
            gap: 16px;
        }

        .topbar {
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .welcome h2 {
            margin: 0;
            font-size: clamp(1.25rem, 2.2vw, 1.9rem);
            letter-spacing: -0.02em;
        }

        .welcome p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 0.95rem;
        }

        .clock {
            text-align: right;
            color: var(--muted);
            font-size: 0.93rem;
            min-width: 170px;
        }

        .clock strong {
            display: block;
            color: #fff;
            font-size: 1.2rem;
            letter-spacing: 0.05em;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .card {
            padding: 16px;
            border-radius: var(--radius-md);
            border: 1px solid var(--line);
            background: rgba(255, 255, 255, 0.03);
        }

        .card .label {
            display: block;
            color: var(--muted);
            font-size: 0.88rem;
            margin-bottom: 8px;
        }

        .card .value {
            font-size: clamp(1.4rem, 2.5vw, 2rem);
            font-weight: 700;
            line-height: 1;
            margin-bottom: 8px;
        }

        .card .delta {
            color: rgba(103, 216, 255, 0.9);
            font-size: 0.86rem;
        }

        .grid {
            display: grid;
            grid-template-columns: 1.3fr 0.9fr;
            gap: 14px;
        }

        .section {
            padding: 18px;
        }

        .section h3 {
            margin: 0 0 12px;
            font-size: 1.06rem;
            letter-spacing: 0.01em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: var(--radius-sm);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        th,
        td {
            padding: 11px 10px;
            text-align: left;
            font-size: 0.9rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        th {
            color: var(--muted);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            background: rgba(255, 255, 255, 0.03);
        }

        tr:last-child td {
            border-bottom: none;
        }

        .announcement-list {
            display: grid;
            gap: 10px;
        }

        .announcement {
            padding: 12px;
            border-radius: var(--radius-sm);
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.03);
        }

        .announcement h4 {
            margin: 0;
            font-size: 0.94rem;
        }

        .announcement p {
            margin: 8px 0 0;
            color: var(--muted);
            line-height: 1.5;
            font-size: 0.86rem;
        }

        .tag {
            display: inline-block;
            margin-top: 10px;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            background: rgba(246, 183, 60, 0.16);
            color: #ffd670;
        }

        .progress-wrap {
            margin-top: 14px;
            display: grid;
            gap: 8px;
        }

        .progress-item span {
            display: flex;
            justify-content: space-between;
            font-size: 0.82rem;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .bar {
            height: 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.1);
            overflow: hidden;
        }

        .bar > div {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--cyan), #9be9ff);
        }

        .bar .ok {
            background: linear-gradient(90deg, var(--ok), #8af2b0);
        }

        .bar .warn {
            background: linear-gradient(90deg, var(--warning), #ffc971);
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 0.82rem;
            padding: 6px;
        }

        @media (max-width: 1080px) {
            .dashboard {
                grid-template-columns: 1fr;
            }

            .sidebar {
                min-height: auto;
                position: static;
            }

            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .dashboard {
                padding: 14px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .clock {
                text-align: left;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            th,
            td {
                padding: 9px 8px;
                font-size: 0.84rem;
            }
        }
    </style>
</head>
<body>
    <main class="dashboard">
        <aside class="panel sidebar">
            <section class="brand">
                <span class="brand-badge">ICCT Faculty</span>
                <h1>Portal Dashboard</h1>
                <p>Track classes, submissions, and student progress in one place.</p>
            </section>

            <nav class="menu">
                <a class="active" href="#">Dashboard</a>
                <a href="#">Class Schedule</a>
                <a href="#">Grades</a>
                <a href="#">Attendance</a>
                <a href="#">Advisory</a>
            </nav>

            <a class="logout" href="login.php">Log Out</a>
        </aside>

        <section class="content">
            <header class="panel topbar">
                <div class="welcome">
                    <h2>Welcome, <?php echo htmlspecialchars($facultyName); ?></h2>
                    <p><?php echo htmlspecialchars($department); ?> | <?php echo htmlspecialchars($today); ?></p>
                </div>
                <div class="clock">
                    <strong id="currentTime">--:--:--</strong>
                    Server Date: <?php echo htmlspecialchars(date("M d, Y")); ?>
                </div>
            </header>

            <section class="cards">
                <?php foreach ($stats as $item): ?>
                    <article class="card panel">
                        <span class="label"><?php echo htmlspecialchars($item["label"]); ?></span>
                        <div class="value"><?php echo htmlspecialchars((string)$item["value"]); ?></div>
                        <div class="delta"><?php echo htmlspecialchars($item["delta"]); ?></div>
                    </article>
                <?php endforeach; ?>
            </section>

            <section class="grid">
                <article class="panel section">
                    <h3>Today's Class Schedule</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Subject</th>
                                <th>Section</th>
                                <th>Room</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($classSchedule as $class): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($class["time"]); ?></td>
                                    <td><?php echo htmlspecialchars($class["subject"]); ?></td>
                                    <td><?php echo htmlspecialchars($class["section"]); ?></td>
                                    <td><?php echo htmlspecialchars($class["room"]); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="progress-wrap">
                        <div class="progress-item">
                            <span><strong>Attendance Compliance</strong><strong>96%</strong></span>
                            <div class="bar"><div class="ok" style="width: 96%"></div></div>
                        </div>
                        <div class="progress-item">
                            <span><strong>Grade Encoding</strong><strong>82%</strong></span>
                            <div class="bar"><div style="width: 82%"></div></div>
                        </div>
                        <div class="progress-item">
                            <span><strong>Research Milestone</strong><strong>61%</strong></span>
                            <div class="bar"><div class="warn" style="width: 61%"></div></div>
                        </div>
                    </div>
                </article>

                <article class="panel section">
                    <h3>Announcements</h3>
                    <div class="announcement-list">
                        <?php foreach ($announcements as $note): ?>
                            <section class="announcement">
                                <h4><?php echo htmlspecialchars($note["title"]); ?></h4>
                                <p><?php echo htmlspecialchars($note["details"]); ?></p>
                                <span class="tag"><?php echo htmlspecialchars($note["tag"]); ?></span>
                            </section>
                        <?php endforeach; ?>
                    </div>
                </article>
            </section>

            <footer class="footer">
                ICCT Colleges Faculty Portal | Dashboard Prototype
            </footer>
        </section>
    </main>

    <script>
        function updateTime() {
            const now = new Date();
            const time = now.toLocaleTimeString([], {
                hour: "2-digit",
                minute: "2-digit",
                second: "2-digit"
            });
            document.getElementById("currentTime").textContent = time;
        }

        updateTime();
        setInterval(updateTime, 1000);
    </script>
</body>
</html>
