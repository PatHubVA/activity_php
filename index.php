<!DOCTYPE html>
<html>
<head>
    <title>Exploring WordPress Customization</title>
</head>
<body>

    <h1>Exploring WordPress Customization</h1>

    <p>Patrick Newbrough</p>
    <p><?php echo date("F j, Y"); ?></p>

    <?php
        // PHP Variables
        $courseName = "Web Development";     // string
        $chapters = 12;                      // integer
        $isFun = true;                       // boolean

        // User-defined function
        function describeCourse($name, $count) {
            return "This course, $name, contains $count chapters.";
        }

        // Display function result
        echo "<h2>" . describeCourse($courseName, $chapters) . "</h2>";

        // Paragraph comparing JavaScript and PHP
        echo "<p>JavaScript runs in the browser, while PHP runs on the server.</p>";
    ?>

</body>
</html>
