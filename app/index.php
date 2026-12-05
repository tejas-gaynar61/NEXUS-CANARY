<?php

// Application configuration from Kubernetes environment variables
$version = getenv('APP_VERSION') ?: 'STABLE VERSION V1';
$deployment = getenv('APP_DEPLOYMENT') ?: 'stable-app';

$traffic = ($deployment === 'stable-app') ? 80 : 20;
$status = "Healthy";

$features = [
    "Reliable & Tested",
    "High Performance",
    "Enterprise Ready"
];

$infrastructure = [
    ["name" => "Kubernetes", "value" => "1 Node", "status" => "Ready"],
    ["name" => "Pods", "value" => "14 / 17", "status" => "Running"],
    ["name" => "Deployments", "value" => "12 / 12", "status" => "Ready"],
    ["name" => "CPU Usage", "value" => "42%", "status" => "Normal"]
];

// Escape dynamic values before displaying them
$version = htmlspecialchars($version, ENT_QUOTES, 'UTF-8');
$deployment = htmlspecialchars($deployment, ENT_QUOTES, 'UTF-8');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUS CANARY | Progressive Delivery Platform</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: '#0b1120',
                        panel: '#111c30',
                        accent: '#22d3ee'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-navy text-white min-h-screen">

<!-- Navigation -->
<nav class="border-b border-slate-800 bg-[#0d1729]">
    <div class="max-w-7xl mx-auto px-6 py-5 flex flex-wrap justify-between items-center gap-4">

        <a href="index.php" class="text-2xl font-bold tracking-wide">
            NEXUS<span class="text-cyan-400">CANARY</span>
        </a>

        <div class="flex flex-wrap gap-6 text-sm text-slate-300">
            <a href="index.php" class="hover:text-cyan-400">Home</a>
            <a href="dashboard.php" class="hover:text-cyan-400">Dashboard</a>
            <a href="about.php" class="hover:text-cyan-400">About</a>
            <a href="contact.php" class="hover:text-cyan-400">Contact</a>
        </div>

        <span class="text-xs bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 px-4 py-2 rounded-full">
            ● Platform Online
        </span>

    </div>
</nav>

<!-- Hero Section -->
<section class="max-w-7xl mx-auto px-6 py-20">

    <div class="grid md:grid-cols-2 gap-14 items-center">

        <div>

            <p class="text-cyan-400 uppercase tracking-[4px] text-sm mb-5">
                Kubernetes Progressive Delivery
            </p>

            <h1 class="text-5xl md:text-6xl font-bold leading-tight mb-6">
                Progressive Delivery.
                <span class="text-cyan-400">Zero Downtime.</span>
            </h1>

            <p class="text-slate-400 text-lg leading-relaxed mb-8">
                Deploy applications safely using Kubernetes and Istio.
                Control traffic between stable and canary releases with
                intelligent progressive delivery.
            </p>

            <div class="flex flex-wrap gap-4">

                <a href="dashboard.php"
                   class="bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-semibold px-7 py-3 rounded-lg">
                    Explore Dashboard →
                </a>

                <a href="about.php"
                   class="border border-slate-600 hover:border-cyan-400 px-7 py-3 rounded-lg">
                    Learn More
                </a>

            </div>

        </div>

        <!-- Current Deployment Card -->
        <div class="bg-panel border border-slate-700 rounded-2xl p-8 shadow-2xl">

            <div class="flex justify-between items-center mb-8">

                <div>
                    <p class="text-slate-400 text-sm">Currently Serving</p>
                    <h2 class="text-2xl font-bold mt-2">
                        <?= $version ?>
                    </h2>
                </div>

                <span class="text-emerald-400 text-sm bg-emerald-500/10 px-3 py-2 rounded-full">
                    ● <?= $status ?>
                </span>

            </div>

            <div class="space-y-5">

                <div class="bg-slate-900 rounded-xl p-5">
                    <p class="text-slate-400 text-sm">Kubernetes Deployment</p>
                    <p class="text-xl font-semibold mt-2">
                        <?= $deployment ?>
                    </p>
                </div>

                <div class="bg-slate-900 rounded-xl p-5">
                    <p class="text-slate-400 text-sm">Release Traffic Target</p>
                    <p class="text-3xl font-bold text-cyan-400 mt-2">
                        <?= $traffic ?>%
                    </p>
                </div>

                <div class="bg-slate-900 rounded-xl p-5">
                    <p class="text-slate-400 text-sm">Delivery Strategy</p>
                    <p class="text-lg font-semibold mt-2">
                        Istio Canary Deployment
                    </p>
                </div>

            </div>

        </div>

    </div>

</section>

<!-- Features -->
<section class="max-w-7xl mx-auto px-6 pb-16">

    <h2 class="text-3xl font-bold mb-8">Platform Capabilities</h2>

    <div class="grid md:grid-cols-3 gap-6">

        <?php foreach ($features as $feature): ?>

            <div class="bg-panel border border-slate-800 rounded-xl p-7">

                <div class="text-cyan-400 text-2xl mb-4">✦</div>

                <h3 class="font-semibold text-lg">
                    <?= htmlspecialchars($feature, ENT_QUOTES, 'UTF-8') ?>
                </h3>

                <p class="text-slate-400 text-sm mt-3">
                    Designed for reliable and controlled application releases.
                </p>

            </div>

        <?php endforeach; ?>

    </div>

</section>

<!-- Infrastructure -->
<section class="max-w-7xl mx-auto px-6 pb-20">

    <h2 class="text-3xl font-bold mb-8">Infrastructure Overview</h2>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <?php foreach ($infrastructure as $item): ?>

            <div class="bg-panel border border-slate-800 rounded-xl p-6">

                <p class="text-slate-400 text-sm">
                    <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <h3 class="text-3xl font-bold my-4">
                    <?= htmlspecialchars($item['value'], ENT_QUOTES, 'UTF-8') ?>
                </h3>

                <p class="text-emerald-400 text-sm">
                    ● <?= htmlspecialchars($item['status'], ENT_QUOTES, 'UTF-8') ?>
                </p>

            </div>

        <?php endforeach; ?>

    </div>

    <p class="text-xs text-slate-500 mt-5">
        Infrastructure figures are demonstration values, not live Kubernetes telemetry.
    </p>

</section>

<!-- Footer -->
<footer class="border-t border-slate-800 bg-[#0d1729]">

    <div class="max-w-7xl mx-auto px-6 py-8 flex flex-wrap justify-between gap-4">

        <p class="text-slate-400 text-sm">
            © <?= date('Y') ?> NEXUS CANARY Platform
        </p>

        <p class="text-slate-500 text-sm">
            Powered by Kubernetes · Istio · Docker · PHP
        </p>

    </div>

</footer>

</body>
</html>
