<?php
// Al-Aqsa University - Web Development 1
// Week 11 - Task 01: Profile Card Generator (cards.php)

// TODO 1: مصفوفة الأشخاص الـ 5
$people = [
    [
        "name"      => "Yara Hazem Sowan",
        "role"      => "Manager",
        "skills"    => ["HTML", "Flutter", "Java", "CSS", "JS", "Python"],
        "image_url" => "photo.jpg"
    ],
    [
        "name"      => "Tariq Mansour",
        "role"      => "Developer",
        "skills"    => ["PHP", "MySQL", "REST APIs"],
        "image_url" => "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="150" height="150" viewBox="0 0 150 150"><rect width="150" height="150" fill="#1e1b4b"/><circle cx="75" cy="42" r="22" fill="#7c4dff"/><rect x="42" y="70" width="66" height="42" rx="8" fill="#89cff0"/><rect x="52" y="114" width="46" height="22" rx="6" fill="#3b82f6"/></svg>')
    ],
    [
        "name"      => "Lina Haddad",
        "role"      => "Designer",
        "skills"    => ["Figma", "UI/UX", "Design Systems"],
        "image_url" => "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="150" height="150" viewBox="0 0 150 150"><rect width="150" height="150" fill="#2e1065"/><polygon points="75,22 98,62 52,62" fill="#ff4081"/><circle cx="75" cy="92" r="24" fill="#c084fc"/><rect x="48" y="118" width="54" height="18" rx="9" fill="#89cff0"/></svg>')
    ],
    [
        "name"      => "Nadia Saleh",
        "role"      => "Analyst",
        "skills"    => ["SQL", "Excel", "Power BI"],
        "image_url" => "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="150" height="150" viewBox="0 0 150 150"><rect width="150" height="150" fill="#0f172a"/><rect x="53" y="24" width="44" height="44" rx="10" fill="#ff6d00"/><polygon points="38,118 75,72 112,118" fill="#89cff0"/><rect x="50" y="120" width="50" height="16" rx="6" fill="#6d28d9"/></svg>')
    ],
    [
        "name"      => "Karim Qasem",
        "role"      => "Tester",
        "skills"    => ["QA", "Selenium", "Postman"],
        "image_url" => "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="150" height="150" viewBox="0 0 150 150"><rect width="150" height="150" fill="#0c1e35"/><circle cx="75" cy="45" r="21" fill="#89cff0"/><rect x="40" y="72" width="70" height="36" rx="18" fill="#2979ff"/><rect x="55" y="112" width="40" height="22" rx="6" fill="#7c4dff"/></svg>')
    ],
];

// TODO 4: دالة إرجاع اللون حسب الدور
function getCardColor(string $role): string {
    return match ($role) {
        "Developer" => "#7c4dff",
        "Designer"  => "#ff4081",
        "Manager"   => "#89cff0",
        "Analyst"   => "#ff6d00",
        "Tester"    => "#2979ff",
        default     => "#757575",
    };
}

// TODO 2: دالة إنشاء HTML لكل بطاقة
function renderCard(array $person): string {
    $color = getCardColor($person["role"]);
    $name = htmlspecialchars($person["name"], ENT_QUOTES, "UTF-8");
    $role = htmlspecialchars($person["role"], ENT_QUOTES, "UTF-8");
    $imageUrl = htmlspecialchars($person["image_url"], ENT_QUOTES, "UTF-8");

    $skillsHtml = "";
    foreach ($person["skills"] as $skill) {
        $safeSkill = htmlspecialchars($skill, ENT_QUOTES, "UTF-8");
        $skillsHtml .= "<span>{$safeSkill}</span>";
    }

    return <<<HTML
    <div class="card">
        <div class="card-color-bar" style="background: {$color};"></div>
        <div class="card-body">
            <img src="{$imageUrl}" alt="{$name}">
            <h3>{$name}</h3>
            <div class="role" style="background: {$color}22; color: {$color}; border: 1px solid {$color}55;">{$role}</div>
            <div class="skills">{$skillsHtml}</div>
        </div>
    </div>
    HTML;
}

// TODO 5: العدد الكلّي والتاريخ الحالي
$totalPeople = count($people);
$currentDate = date("F j, Y");

// TODO 6: قراءة البحث والفلترة
$searchQuery = trim($_GET["search"] ?? "");
$filteredPeople = $people;

if ($searchQuery !== "") {
    $filteredPeople = array_filter($people, function (array $person) use ($searchQuery): bool {
        return stripos($person["name"], $searchQuery) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 01 - Profile Card Generator</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top, #17153b 0%, #0b0d17 55%, #07080f 100%);
            color: #e6f1ff;
            line-height: 1.6;
            min-height: 100vh;
        }
        .header {
            background: linear-gradient(135deg, #0b0d17, #1e1b4b 55%, #1d4ed8);
            padding: 30px 20px;
            text-align: center;
            border-bottom: 3px solid #89cff0;
        }
        .header .logo-row {
            display: flex; align-items: center; justify-content: center; gap: 15px; margin-bottom: 10px;
        }
        .header h1 { font-size: 1.8rem; color: #fff; margin-bottom: 5px; }
        .header h1 span { color: #89cff0; }
        .header p { color: #c7d2fe; font-size: 0.95rem; }

        .container { max-width: 1100px; margin: 0 auto; padding: 30px 20px; }

        .stats {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .stat-box {
            background: rgba(137, 207, 240, 0.06);
            border: 1px solid rgba(137, 207, 240, 0.22);
            border-radius: 12px;
            padding: 15px 30px;
            text-align: center;
        }
        .stat-box .number { font-size: 2rem; font-weight: 800; color: #89cff0; }
        .stat-box .label { font-size: 0.85rem; color: #a5b4fc; }

        .search-form {
            text-align: center;
            margin-bottom: 30px;
        }
        .search-form input[type="text"] {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(137, 207, 240, 0.25);
            color: #e6f1ff;
            padding: 12px 20px;
            border-radius: 30px;
            font-size: 1rem;
            width: 300px;
            outline: none;
            font-family: 'Inter', sans-serif;
        }
        .search-form input[type="text"]:focus {
            border-color: #89cff0;
            box-shadow: 0 0 0 3px rgba(137, 207, 240, 0.15);
        }
        .search-form button {
            background: linear-gradient(135deg, #7c4dff, #2979ff);
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-left: 10px;
            font-family: 'Inter', sans-serif;
        }
        .search-form button:hover { filter: brightness(1.12); }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }
        .card {
            background: rgba(15, 23, 42, 0.82);
            border: 1px solid rgba(124, 77, 255, 0.28);
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(41, 121, 255, 0.22);
            border-color: #89cff0;
        }
        .card-color-bar { height: 5px; }
        .card-body { padding: 25px; text-align: center; }
        .card-body img {
            width: 80px; height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid #89cff0;
        }
        .card-body h3 { color: #fff; font-size: 1.2rem; margin-bottom: 5px; }
        .card-body .role {
            font-size: 0.85rem;
            font-weight: 600;
            padding: 3px 12px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 12px;
        }
        .card-body .skills { color: #cbd5e1; font-size: 0.85rem; }
        .card-body .skills span {
            display: inline-block;
            background: rgba(137, 207, 240, 0.1);
            border: 1px solid rgba(137, 207, 240, 0.2);
            color: #bae6fd;
            padding: 3px 10px;
            border-radius: 12px;
            margin: 3px;
            font-size: 0.8rem;
        }

        .no-results {
            text-align: center;
            padding: 50px 20px;
            color: #94a3b8;
            font-size: 1.1rem;
            grid-column: 1 / -1;
        }

        .footer {
            text-align: center;
            padding: 30px 20px;
            border-top: 1px solid rgba(137, 207, 240, 0.14);
            color: #89cff0;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="logo-row">
        <img src="https://alaqsa.edu.ps/site/MainPage/Resources/img/logo.png" alt="Al-Aqsa University" style="width:50px;height:50px;border-radius:10px;object-fit:contain;background:#fff;padding:3px;">
        <span style="color:#e6f1ff;font-weight:600;">Al-Aqsa University</span>
    </div>
    <h1>Profile <span>Card Generator</span></h1>
    <p>Week 11 - Task 01: PHP Arrays, Functions & Loops</p>
</div>

<div class="container">

    <!-- TODO 5: Stats -->
    <div class="stats">
        <div class="stat-box">
            <div class="number"><?= $totalPeople ?></div>
            <div class="label">Total People</div>
        </div>
        <div class="stat-box">
            <div class="number"><?= htmlspecialchars($currentDate, ENT_QUOTES, "UTF-8") ?></div>
            <div class="label">Current Date</div>
        </div>
    </div>

    <!-- TODO 6: Search form -->
    <form class="search-form" method="GET" action="">
        <input type="text" name="search" placeholder="Search by name..." value="<?= htmlspecialchars($searchQuery, ENT_QUOTES, "UTF-8") ?>">
        <button type="submit">Search</button>
    </form>

    <!-- TODO 3: Cards grid -->
    <div class="cards-grid">
        <?php if (!empty($filteredPeople)): ?>
            <?php foreach ($filteredPeople as $person): ?>
                <?= renderCard($person) ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="no-results">
                <p>No matching profiles found.</p>
            </div>
        <?php endif; ?>
    </div>

</div>

<div class="footer">
    Al-Aqsa University - Web Development 1
</div>

</body>
</html>