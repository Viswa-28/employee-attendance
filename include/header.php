<?php
$page = basename($_SERVER['PHP_SELF']);



?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php 
        if ($page == 'index.php') {
            echo "Home Page";
        } elseif ($page == 'about.php') {
            echo "About Us";
        } elseif ($page == 'contact.php') {
            echo "Contact Us";
        } else {
            echo "My Website";
        }

        ?>
        </title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<link rel="stylesheet" href="css/style.css">

<!-- Prevent repeated clicks: disable submit buttons after first submit -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('form').forEach(function(form) {
        form.addEventListener('submit', function() {
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function(btn) {
                try { btn.disabled = true; } catch (e) {}
                btn.classList.add('disabled');
            });
        });
    });
});
</script>

</head>
<body class="bg-dark vh-100">
 





<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>