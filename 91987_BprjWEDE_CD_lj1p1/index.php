<?php
// Set the browser title before loading the shared page layout.
$pageTitle = 'Home | Dean Strijbosch';
require __DIR__ . '/header.php';
?>

<!-- The home page introduces Dean and shows his favourite songs. -->
<div class="site-main">
    <section class="panel profile-panel">
        <div class="profile-copy">
            <h1 class="page-title">Home</h1>
            <h2>Hi, My name is Dean Strijbosch</h2>
            <p class="eyebrow">Software Engineering student</p>
            <p>
                I'm 20 years old, and I was born and raised in Helmond. 
                I'm studying Software Engineering (bilingual), Level 4 In TerAA, Helmond. 
                I have been following this optional course for three years.
            </p>
            <a class="button-link" href="calculator.php">Try my calculator</a>
        </div>
        <img
            class="profile-photo"
            src="images/profile%20picture%20Ter%20AA%20Graduation.jpg"
            alt="Dean Strijbosch at his Ter AA graduation"
        >
    </section>

    <section class="panel">
        <h2>My favourite songs</h2>
        <ol class="song-list">
            <li><span>Opusteno</span><span>Aco Pejovic</span></li>
            <li><span>A gdje si ti</span><span>Đavoli, Neno Belon</span></li>
            <li><span>Mostarska</span><span>Dino Merlin</span></li>
        </ol>
    </section>
</div>

<?php require __DIR__ . '/footer.php'; ?>
