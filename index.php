<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Handling</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="./main.js"></script>
</head>

<body>

    <div class="form-container">
        <form action="logics.php" method="POST">
            <h1>Form Handling</h1>
            <div class="input-group">
                <input type="text" name="name" id="name" placeholder="Name">
                <span id="nameErr"></span>
            </div>

            <div class="input-group">
                <textarea name="message" id="message" placeholder="Message"></textarea>
                <span id="nameErr"></span>
            </div>

            <div class="input-group">
                <button name="submit">Submit</button>
            </div>

        </form>
    </div>

</body>

</html>