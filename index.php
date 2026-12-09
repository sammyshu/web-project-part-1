<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<!-- 
     index.php (home page)
     Written by Sammy Alabsi
     COS10026 Web Technology Project, Group 7
     Website design inspired by AirBNB and Stripe. The Hero section was inspired by Stripe,
     while AirBNB inspired the rounded card-centric design
-->
<html lang="en">
    <head>
        <meta charset="UTF-8"/>
        <meta name = "description" content="Sports & Fitness Main Page">
        <meta name="author" content="Sammy Alabsi (106687632), Group 7"/>
        <link rel="stylesheet" href="styles/style.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <style>
:root{
    --padding:  clamp(2.5rem, 6vw, 5rem) clamp(1.5rem, 5vw, 4rem);
}
.hero-section {
    box-sizing: border-box;
    position: relative;
    overflow: hidden;
    border-radius: 32px;
    padding: var(--padding);
    margin: 0 auto;
    max-width: 1100px;
    color: #fff;
    background:
        radial-gradient(circle at 20% 0%, #7b6dff 0%, transparent 50%),
        radial-gradient(circle at 90% 100%, #1a0f9e 0%, transparent 55%),
        #4231ff;
    box-shadow:
        0 20px 50px -15px rgba(66, 49, 255, 0.55),
        inset 0 1px 0 rgba(255, 255, 255, 0.25);

}


.hero-title {
    
    
    margin: 0 0 1rem;
    font-size: clamp(2.25rem, 6vw, 4.5rem);
    line-height: 1.05;
    letter-spacing: -0.06em;
    font-weight: 800;
    background: linear-gradient(180deg, #ffffff 30%, #c9c4ff);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}


            .product {
                padding: 2vw;
                margin: 0;
                text-align: center;
                justify-items: flex-start;
                background-color: #ffffff;
                border: 1px solid #e0e0e0;
                border-radius: 50px;      
                box-shadow: 0 0.5vw 1vw #4231ff40;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .product:hover {
                transform: translateY(.3em);
                box-shadow: 0 1vw 2vw #4231ff66;
            }
            .products-list{
                box-sizing: border-box;      
                display:flex;
                max-width: 1100px;
                justify-content: center;
                margin: 0 auto;

            }

            .testimonial {
                box-sizing: border-box;
                display: flex;
                flex-wrap: wrap;
                gap: 2rem;
                align-items: center;
                max-width: 1100px;
                margin: 2.5rem auto 0;
                padding: 1.5rem;
                background-color: #ffffff;
                border-radius: 32px;
                box-shadow: 0 0.5vw 1vw #4231ff40;
            }

            .testimonial img {
                width: 320px;
                max-width: 100%;
                height: auto;
                border-radius: 24px;
                flex-shrink: 0;
            }

            .testimonial blockquote {
                flex: 1;
                min-width: 260px;
                margin: 0;
                border-left: none;
                padding: 0;
                font-size: 1.1rem;
                line-height: 1.6;
            }

            .testimonial figcaption {
                flex-basis: 100%;
                margin-top: 0.5rem;
                font-weight: bold;
                color: var(--logo-blue);
            }

            /* change call to action, it was colors hindering accessibility */
            .hero-call-to-action a {
                display: inline-block;
                background: #ffffff;
                color: var(--logo-blue);
                padding: 0.8rem 1.6rem;
                border-radius: 999px;
                font-weight: 700;
                text-decoration: none;
            }

            .subtitle{
                background: linear-gradient(180deg, black, 70%,#4231ff); 
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
               text-align: center;
            }


        </style>
        <title>MatchFit Sports</title>
    </head>
    <body>
    <?php require_once __DIR__ . '/header.inc'; ?>
        <main id="main-content">
        <div class = "container">
        <div class="hero-section">
            <h1 class = "hero-title" >MatchFit Sports</h1>
            <h2 style="font-size: 2em; color: white; font-style:italic">Gear Up. Go Beyond.</h2>
            <p id="description-paragraph" style="color:white;">MatchFit Sports is Australia's premier community sports organization, 
                developing club membership systems, event registration platforms,
                and fitness tracking apps, for members, coaches, and clubs to stay 
                integrated with the technological world.</p>
                
                <p class="hero-call-to-action"><a href="apply.php">Apply for a job</a></p>

        </div>
        
        <h2 class = "subtitle">Our Products:</h2>
        <div class = "products-list">
            <div class = "product">
                <h2 class = "subtitle">ClubHub</h2>
                <p>ClubHub is an all-in-one club management system that lets organizations handle memberships, schedules, and communication in one place.</p>
            </div>      
            <div class = "product">
                <h2 class = "subtitle">EventReg</h2>
                <p>EventReg simplifies sports event registration, allowing clubs to create tournaments and members to sign up in just a few clicks.</p>
            </div>         
            <div class = "product">
                <h2 class = "subtitle">FiTrack</h2>
                <p>FiTrack helps members and coaches monitor workouts, track fitness goals, and view progress through easy-to-read dashboards.</p>
            </div>
        </div>

        <h2 class = "subtitle">What our clients say:</h2>
        <figure class = "testimonial">
            <img src="images/testimonial-coach.jpg" alt="A club coach checking FiTrack on a laptop during a training session" width="1200" height="801">
            <blockquote>
                <p>FiTrack gave our coaches one place for training plans and progress. Our members actually look at it, and I stopped chasing paper sign-up sheets a year ago.</p>
            </blockquote>
            <figcaption>Pavel D., Community Club Coach (not a real testimonial)</figcaption>
        </figure>

        <h2 class = "subtitle">Open Roles:</h2>
        <div class="table-scroll"> <!-- for small screens/mobile compatibility -->
        <table class = "data-table">
            <caption>Applications close on 30 November 2026. Apply with the reference number via the Apply page.</caption>
            <thead>
                <tr>
                    <th scope="col">Role</th>
                    <th scope="col">Reference</th>
                    <th scope="col">Salary</th>
                    <th scope="col">Reports to</th>
                    <th scope="col">Location</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th scope="row">Front-End Developer, Member Portal</th>
                    <td>FE204</td>
                    <td>$78,000 to $90,000 a year plus super</td>
                    <td>Digital Product Manager</td>
                    <td rowspan="2">Melbourne</td>
                </tr>
                <tr>
                    <th scope="row">UX/UI Designer, Event Registration</th>
                    <td>UX318</td>
                    <td>$72,000 to $85,000 a year plus super</td>
                    <td>Head of Design</td>
                </tr>
            </tbody>
        </table>
        </div>
        </div>
        </main>
        
        <?php require __DIR__ . '/footer.inc'; ?>
        
    </body>
</html>