<?php
// Set the browser title and the background class used by the shared layout.
$pageTitle = 'Projects | Dean Strijbosch';
$pageClass = 'projects-page';
require __DIR__ . '/header.php';
?>

<!-- This section links visitors to the calculator and converter projects. -->
<section class="panel">
    <h1 class="page-title">Projects</h1>
    <p class="eyebrow">What I'm building</p>
    <h2>My projects</h2>
    <p>These projects show some of the web development work I have been learning.</p>

    <div class="project-grid">
        <article class="project-card">
            <h3>PHP Calculator++</h3>
            <p>Perform common calculations with two numbers and choose one or more operations.</p>
            <a class="text-link" href="calculator.php">Open the calculator</a>
        </article>
        <article class="project-card">
            <h3>Converter</h3>
            <p>Convert the values between different units.</p>
            <a class="text-link" href="converter.php">Open the converter</a>
        </article>
    </div>
</section>

<!-- These cards describe the APPR, WEB and EBSY projects with their images. -->
<section class="panel bprj-projects">
    <p class="eyebrow">BPRJ - SD26</p>
    <h2>Three projects I've been working on</h2>
    <p>These projects were made for three different subjects: APPR, WEB and EBSY.</p>

    <div class="project-overview">
        <article class="project-card detailed-project">
            <h3>HackersTerminal and HackersConsole</h3>
            <p class="project-subject">Subject: APPR</p>
            <p>For APPR, I built a HackersTerminal and HackersConsole using C#.</p>
            <div class="project-gallery">
                <figure>
                    <img src="images/Form%20HackersConsole%20Output.png" alt="HackersConsole form and output">
                    <figcaption>HackersConsole output</figcaption>
                </figure>
                <figure>
                    <img src="images/HackersTerminal%20Ouput.png" alt="HackersTerminal output">
                    <figcaption>HackersTerminal output</figcaption>
                </figure>
            </div>
        </article>

        <article class="project-card detailed-project">
            <h3>Frontend and Backend assignments</h3>
            <p class="project-subject">Subject: WEB</p>
            <p>
                For WEB, I built a calculator layout in HTML and CSS for a FrontEnd
                assignment and a mini-website in PHP for a BackEnd assignment.
            </p>
            <div class="project-gallery">
                <figure>
                    <img src="images/Calculator%20frontend%20layout%20.png" alt="Calculator layout made with HTML and CSS">
                    <figcaption>Calculator FrontEnd layout</figcaption>
                </figure>
                <figure>
                    <img src="images/Mini%20Website%20Backend%20PHP.png" alt="Mini-website made with PHP">
                    <figcaption>Mini-Website BackEnd assignment</figcaption>
                </figure>
            </div>
        </article>

        <article class="project-card detailed-project">
            <h3>Bike-Light circuit</h3>
            <p class="project-subject">Subject: EBSY</p>
            <p>
                For EBSY, I built a physical bike-light circuit with Arduino and
                programmed it in C++.
            </p>
            <div class="project-gallery">
                <figure>
                    <img src="images/Bike%20Light%20Physical%20Arduino%20Circuit.jpg" alt="Physical Arduino bike-light circuit">
                    <figcaption>Physical Arduino circuit</figcaption>
                </figure>
                <figure>
                    <img src="images/Script%20for%20Bike%20Light%20in%20Arduino%20IDE.png" alt="C++ bike-light script in Arduino IDE">
                    <figcaption>Bike-light script in Arduino IDE</figcaption>
                </figure>
            </div>
        </article>
    </div>
</section>

<!-- List the school subjects learned during the projects. -->
<section class="panel learned-subjects">
    <h2>Subjects I've learned</h2>
    <ul>
        <li>Dutch</li>
        <li>English</li>
        <li>Maths</li>
    </ul>
</section>

<?php require __DIR__ . '/footer.php'; ?>
