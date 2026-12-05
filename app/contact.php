
<?php
$success = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === "") {
        $error = "Please enter a valid name, email and message.";
    } else {
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | NEXUS CANARY</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-950 text-white">

<nav class="border-b border-slate-800 px-8 py-5 flex justify-between">
    <h1 class="text-2xl font-bold">NEXUS <span class="text-cyan-400">CANARY</span></h1>

    <div class="flex gap-6 text-slate-300">
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="about.php">About</a>
        <a href="contact.php" class="text-cyan-400">Contact</a>
    </div>
</nav>

<main class="max-w-3xl mx-auto px-8 py-20">

    <p class="text-cyan-400 tracking-widest">GET IN TOUCH</p>

    <h2 class="text-4xl font-bold mt-4">Contact NEXUS CANARY</h2>

    <p class="text-slate-400 mt-4">
        Have a question about the platform? Send us a message.
    </p>

    <?php if ($success): ?>

        <div class="bg-green-950 border border-green-600 text-green-300 p-5 rounded-xl mt-8">
            Your message passed validation successfully. Database storage is not configured yet.
        </div>

    <?php endif; ?>

    <?php if ($error !== ""): ?>

        <div class="bg-red-950 border border-red-600 text-red-300 p-5 rounded-xl mt-8">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>

    <form method="POST" action="contact.php"
          class="bg-slate-900 border border-slate-800 rounded-2xl p-8 mt-10 space-y-6">

        <div>
            <label class="block text-slate-300 mb-2">Your Name</label>
            <input type="text" name="name" required
                   class="w-full bg-slate-950 border border-slate-700 rounded-xl p-4 text-white">
        </div>

        <div>
            <label class="block text-slate-300 mb-2">Email Address</label>
            <input type="email" name="email" required
                   class="w-full bg-slate-950 border border-slate-700 rounded-xl p-4 text-white">
        </div>

        <div>
            <label class="block text-slate-300 mb-2">Message</label>
            <textarea name="message" rows="5" required
                      class="w-full bg-slate-950 border border-slate-700 rounded-xl p-4 text-white"></textarea>
        </div>

        <button type="submit"
                class="bg-blue-600 hover:bg-blue-500 px-8 py-3 rounded-xl font-semibold">
            Send Message →
        </button>

    </form>

</main>

<footer class="border-t border-slate-800 text-center p-8 text-slate-500">
    NEXUS CANARY © <?= date("Y") ?>
</footer>

</body>
</html>
