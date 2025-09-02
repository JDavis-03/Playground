<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP, CSS, and JS Example</title>

    <!-- Link to the external CSS file -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h1>A PHP-Powered Web Page</h1>
    </header>

    <main>
        <?php
            // This is a block of PHP code
            $greeting = "Hello from the server!";
            echo "<p>Here's a message from PHP: <strong>$greeting</strong></p>";
        ?>

        <p>This paragraph is standard HTML content.</p>
        <button id="myButton">Click Me</button>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> My Project</p>
    </footer>
