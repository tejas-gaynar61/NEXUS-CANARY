
<?php
$technologies = [
    ["name" => "Kubernetes", "description" => "Container orchestration and workload management", "icon" => "☸️"],
    ["name" => "Istio", "description" => "Service mesh and progressive traffic routing", "icon" => "🔀"],
    ["name" => "Docker", "description" => "Application containerization", "icon" => "🐳"],
    ["name" => "PHP", "description" => "Dynamic server-side application development", "icon" => "🐘"],
    ["name" => "NGINX", "description" => "Web server and PHP-FPM integration", "icon" => "🌐"],
    ["name" => "Tailwind CSS", "description" => "Responsive frontend styling", "icon" => "🎨"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | NEXUS CANARY</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-950 text-white">

<nav class="border-b border-slate-800 px-8 py-5 flex justify-between">
    <h1 class="text-2xl font-bold">NEXUS <span class="text-cyan-400">CANARY</span></h1>

    <div class="flex gap-6 text-slate-300">
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="about.php" class="text-cyan-400">About</a>
        <a href="contact.php">Contact</a>
    </div>
</nav>

<main class="max-w-6xl mx-auto px-8 py-20">

    <p class="text-cyan-400 tracking-widest">ABOUT THE PROJECT</p>

    <h2 class="text-5xl font-bold mt-4">
        Engineering Reliable
        <span class="text-cyan-400">Deployments.</span>
    </h2>

    <p class="text-slate-400 text-lg mt-8 leading-relaxed max-w-3xl">
        NEXUS CANARY is a Kubernetes progressive delivery platform
        demonstrating how modern applications can be released safely
        using canary deployments and service mesh traffic management.
    </p>

    <section class="mt-16">

        <h3 class="text-3xl font-bold mb-8">Technology Stack</h3>

        <div class="grid md:grid-cols-3 gap-6">

            <?php foreach ($technologies as $tech): ?>

                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-7">

                    <div class="text-4xl"><?= $tech["icon"] ?></div>

                    <h4 class="text-xl font-bold mt-5">
                        <?= htmlspecialchars($tech["name"]) ?>
                    </h4>

                    <p class="text-slate-400 mt-3">
                        <?= htmlspecialchars($tech["description"]) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

    <section class="mt-16 bg-slate-900 border border-blue-500 rounded-2xl p-8">

        <h3 class="text-2xl font-bold">Progressive Delivery Workflow</h3>

        <div class="grid md:grid-cols-3 gap-6 mt-8">

            <div>
                <p class="text-green-400 text-xl font-bold">01 — Stable</p>
                <p class="text-slate-400 mt-2">Existing application serves production traffic.</p>
            </div>

            <div>
                <p class="text-blue-400 text-xl font-bold">02 — Canary</p>
                <p class="text-slate-400 mt-2">New release receives a controlled share of traffic.</p>
            </div>

            <div>
                <p class="text-purple-400 text-xl font-bold">03 — Promotion</p>
                <p class="text-slate-400 mt-2">Successful releases can be promoted to full traffic.</p>
            </div>

        </div>

    </section>

</main>

<footer class="border-t border-slate-800 text-center p-8 text-slate-500">
    NEXUS CANARY © <?= date("Y") ?>
</footer>

</body>
</html>
