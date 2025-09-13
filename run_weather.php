<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $city = escapeshellarg($_POST["city"]);
    $receiver = escapeshellarg($_POST["receiver"]);

    // ✅ Use the real python path
    $python = "C:\\Users\\raymo\\AppData\\Local\\Programs\\Python\\Python313\\python.exe";
    $script = "C:\\xampp\\htdocs\\pythonprajik\\integration.py";

    // Wrap both paths in quotes (important for Windows paths with spaces)
    $command = "\"$python\" \"$script\" $city $receiver";

    // DEBUG: print the command first
    echo "<p><b>Command:</b> $command</p>";

    // Run and capture output
    $output = shell_exec($command . " 2>&1");

    echo "<pre>$output</pre>";
}
?>
