
<?php
$metrics = [
    ["name" => "Kubernetes Nodes", "value" => "1", "status" => "Healthy", "icon" => "☸️"],
    ["name" => "Running Pods", "value" => "14", "status" => "Running", "icon" => "📦"],
    ["name" => "Deployments", "value" => "12", "status" => "Ready", "icon" => "🚀"],
    ["name" => "CPU Utilization", "value" => "42%", "status" => "Normal", "icon" => "⚡"]
];

$deployments = [
    ["name" => "stable-app", "version" => "v1", "replicas" => "2/2", "status" => "Healthy"],
    ["name" => "canary-app", "version" => "v2", "replicas" => "1/1", "status" => "Healthy"]
];

$activities = [
    ["event" => "Stable deployment running", "time" => "Active", "status" => "success"],
    ["event" => "Canary deployment running", "time" => "Active", "status" => "success"],
    ["event" => "Istio traffic routing configured", "time" => "80/20 split", "status" => "success"],
    ["event" => "PHP application deployed", "time" => "Latest", "status" => "success"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUS CANARY | Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-950 text-white min-h-screen">

<nav class="border-b border-slate-800 px-8 py-5 flex justify-between items-center">
    <h1 class="text-2xl font-bold">
        NEXUS <span class="text-cyan-400">CANARY</span>
    </h1>

    <div class="flex gap-6 text-slate-300">
        <a href="index.php">Home</a>
        <a href="dashboard.php" class="text-cyan-400">Dashboard</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </div>
</nav>

<main class="p-8">

    <div class="flex flex-wrap justify-between items-center gap-4 mb-10">
        <div>
            <p class="text-cyan-400 tracking-widest text-sm">INFRASTRUCTURE OVERVIEW</p>
            <h2 class="text-4xl font-bold mt-2">Operations Dashboard</h2>
            <p class="text-slate-400 mt-2">Monitor your progressive delivery environment.</p>
        </div>

        <span class="bg-green-950 text-green-400 border border-green-700 px-5 py-3 rounded-xl">
            ● All Systems Operational
        </span>
    </div>

    <!-- Metrics -->

    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <?php foreach ($metrics as $metric): ?>

            <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl">

                <p class="text-3xl"><?= $metric["icon"] ?></p>

                <p class="text-slate-400 mt-4">
                    <?= htmlspecialchars($metric["name"]) ?>
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    <?= htmlspecialchars($metric["value"]) ?>
                </h3>

                <p class="text-green-400 text-sm mt-3">
                    ● <?= htmlspecialchars($metric["status"]) ?>
                </p>

            </div>

        <?php endforeach; ?>

    </section>

    <!-- Traffic Distribution -->

    <section class="bg-slate-900 border border-slate-800 rounded-2xl p-8 mt-10">

        <h3 class="text-2xl font-bold">Traffic Distribution</h3>

        <p class="text-slate-400 mt-2">Istio progressive delivery configuration</p>

        <div class="flex justify-between mt-8 mb-3">
            <span class="text-green-400">Stable V1 – 80%</span>
            <span class="text-blue-400">Canary V2 – 20%</span>
        </div>

        <div class="flex h-5 rounded-full overflow-hidden bg-slate-800">
            <div class="bg-green-500" style="width:80%"></div>
            <div class="bg-blue-500" style="width:20%"></div>
        </div>

        <p class="text-slate-500 text-sm mt-4">
            Traffic weights shown are configured demonstration values.
        </p>

    </section>

    <!-- Deployments -->

    <section class="mt-10">

        <h3 class="text-2xl font-bold mb-6">Application Deployments</h3>

        <div class="overflow-x-auto bg-slate-900 border border-slate-800 rounded-2xl">

            <table class="w-full text-left">

                <thead class="text-slate-400 border-b border-slate-700">
                    <tr>
                        <th class="p-5">Application</th>
                        <th class="p-5">Version</th>
                        <th class="p-5">Replicas</th>
                        <th class="p-5">Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($deployments as $deployment): ?>

                        <tr class="border-b border-slate-800">
                            <td class="p-5 font-semibold">
                                <?= htmlspecialchars($deployment["name"]) ?>
                            </td>

                            <td class="p-5">
                                <?= htmlspecialchars($deployment["version"]) ?>
                            </td>

                            <td class="p-5">
                                <?= htmlspecialchars($deployment["replicas"]) ?>
                            </td>

                            <td class="p-5 text-green-400">
                                ● <?= htmlspecialchars($deployment["status"]) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </section>

    <!-- Recent Activity -->

    <section class="mt-10">

        <h3 class="text-2xl font-bold mb-6">Recent Activity</h3>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-6">

            <?php foreach ($activities as $activity): ?>

                <div class="flex justify-between gap-4 border-b border-slate-800 pb-4">

                    <p class="text-slate-200">
                        <span class="text-green-400">●</span>
                        <?= htmlspecialchars($activity["event"]) ?>
                    </p>

                    <span class="text-slate-400 text-sm">
                        <?= htmlspecialchars($activity["time"]) ?>
                    </span>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

</main>

<footer class="border-t border-slate-800 text-center text-slate-500 p-8 mt-12">
    NEXUS CANARY © <?= date("Y") ?> | Kubernetes · Istio · PHP
</footer>

</body>
</html>
