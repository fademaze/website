<?php
include __DIR__ . "/components/snowflakes.php";
include __DIR__ . "/dependencies.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FadeMaze is my personal blog and hobby project dedicated to homelabbing, Linux and IT tips.">
    <title>FadeMaze</title>
    <link rel="preload" href="./assets/fonts/zalando-sans-expanded-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="./assets/css/style.css">
    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@700&display=swap" rel="stylesheet">
    <script src="./assets/js/script.js" defer></script>
</head>
<body>
    <?php include __DIR__ . "/components/navbar.php"; ?>

    <main>
        <h1 class="site-title"><span style="color: #ff2c2c; letter-spacing: 15px">★</span>FadeMaze</h1>

        <p>
            Hello! I'm FadeMaze, an IT enthusiast and dream to become a
            <b>Linux system administrator.</b> I mostly code in HTML, JS, PHP,
            MySQL, Node.js and Python.

            <br><br>

            At the moment I'm learning and experimenting with Linux,
            websites and cybersecurity. I've also built Discord bots and
            hosted Minecraft servers since ~2020.
        </p>
        <hr>

        <section id="faq">
            <h3>Frequently Asked Questions</h3>

            <p>No one has asked me questions yet, but I've made some myself in case :)<br><i>Form coming soon...</i></p>

            <label for="faq-select">Choose a question:</label>

            <select id="faq-select">
                <option value="" selected disabled>
                    Choose a question here!
                </option>
                <option value="hosting">Where is this page hosted?</option>
                <option value="it_introduction">What made you interested in IT?</option>
                <option value="using_ai">Do you use AI?</option>
                <option value="mc_mods">Do you create Minecraft mods?</option>
            </select>

            <div id="faq-answers" aria-live="polite">
                <p data-answer="hosting" hidden>
                    This page is currently hosted at <a href="//uniweb.no">Uniweb.no</a>.
                    I thought of self-hosting it, but I didn't feel comfortable with exposing my home network.
                </p>

                <p data-answer="it_introduction" hidden>
                    I became interested in IT when I got a spare laptop from my family
                    (Windows 10) and got a programming book from my parents at
                    <a href="//ark.no">Ark</a>.
                </p>

                <p data-answer="mc_mods" hidden>
                    No, I do not create Minecraft mods, but I have experience
                    with Minecraft servers.
                </p>

                <p data-answer="using_ai" hidden>
                    Yes, I sometimes use AI as a tool to help me build projects faster.
                    <br>
                    And <b>no, the website is not vibecoded</b>.
                    I get most elements from
                    <a href="https://21st.dev">21st.dev</a> and
                    <a href="https://reactbits.dev">reactbits.dev</a>,
                    and AI for a few fixes.
                </p>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>© <span id="year">2026</span> FadeMaze</p>
    </footer>
    <script>document.getElementById("year").textContent = new Date().getFullYear();</script>

</body>
</html>
