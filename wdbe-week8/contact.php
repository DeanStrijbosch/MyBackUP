<?php

// require_once is used for the functions because they should only be
// loaded once during the execution of this page.
require_once __DIR__ . "/inc/functions.php";

$pageTitle = getPageTitle("Contact");

// require is used for the header because the page needs the header
// to display correctly.
require __DIR__ . "/inc/header.php";

?>

<h2>Contact</h2>

<p>
    You can contact us using the information below.
</p>

<p>
    Email: example@example.com
</p>

<p>
    Phone: 0123-456789
</p>

<?php

// include is used for the footer because it is a reusable layout component.
include __DIR__ . "/inc/footer.php";

?>