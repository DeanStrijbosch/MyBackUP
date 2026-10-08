<?php

// require is used because the header is essential for the page layout.
// If the header cannot be loaded, the page should stop.
require __DIR__ . "/inc/header.php";

?>

<h2>About Us</h2>

<p>
    Welcome to the About page.
</p>

<p>
    This mini-site was created as a PHP exercise.
</p>

<?php

// include is used for the footer because it is a reusable layout component.
include __DIR__ . "/inc/footer.php";

?>