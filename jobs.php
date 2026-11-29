<?php
require_once 'connection.php';

$query = "SELECT * FROM jobs;";
$jobs = connect_to_db_and_retrieve_data($query, __FILE__);
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Careers at MatchFit: current vacancies for a Front-End Developer and a UX/UI Designer.">
  <meta name="keywords" content="MatchFit, jobs, careers, web developer, UX designer, sports, fitness">
  <meta name="author" content="YOUR NAME, Group G07">
  <link rel="stylesheet" href="styles.css">
  <title>Jobs | MatchFit Sports</title>
  <style>

/* ===== MATCHFIT JOBS PAGE ===== */

/* Main content container */
main {
    max-width: 1100px;
    margin: 0 auto;
    padding: 2rem;
}

/* Hero section */
main > h1 {
    background: linear-gradient(135deg,#6557ff,#2818c7);
    color: white;
    padding: 40px;
    border-radius: 30px;
    text-align: center;
    font-size: 48px;
    box-shadow: 0 15px 40px rgba(72,52,212,0.35);
    margin-bottom: 25px;
}

main > p:first-of-type {
    text-align: center;
    font-size: 1.2rem;
    color: #555;
    margin-bottom: 40px;
}

/* Section titles */
h2 {
    color: #2818c7;
    font-size: 2rem;
    margin-top: 50px;
    margin-bottom: 20px;
    border-left: 6px solid #4f46ff;
    padding-left: 15px;
}

/* Job cards */
article {
    background: white;
    padding: 35px;
    margin-bottom: 35px;
    border-radius: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    border-top: 6px solid #4f46ff;
}

article:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 45px rgba(76,70,255,0.2);
}

/* Job titles */
article h3 {
    color: #2c2c8d;
    font-size: 30px;
    margin-top: 0;
}

/* Subheadings */
h4 {
    color: #4f46ff;
    margin-top: 25px;
    margin-bottom: 10px;
    font-size: 1.1rem;
}

/* Lists */
ul {
    padding-left: 25px;
}

li {
    margin-bottom: 8px;
    line-height: 1.6;
}

/* Reference number */
.ref-number {
    color: #ff6b35;
    font-weight: bold;
    font-size: 20px;
}

/* Salary / details styling */
dl {
    background: #f8f8ff;
    padding: 20px;
    border-radius: 15px;
    margin: 20px 0;
}

dt {
    font-weight: bold;
    color: #2818c7;
}

dd {
    margin-bottom: 12px;
    margin-left: 0;
}

/* Apply button */
article p a[href*="apply"] {
    display: inline-block;
    margin-top: 20px;
    padding: 14px 28px;
    text-decoration: none;
    color: white;
    background: linear-gradient(135deg,#5b50ff,#2a18d3);
    border-radius: 999px;
    transition: 0.3s;
    font-weight: bold;
}

article a[href*="apply"]:hover {
    background: linear-gradient(135deg,#2a18d3,#180cb5);
    transform: scale(1.05);
}

/* Intro notice */
strong {
    color: #2818c7;
}

/* Accessibility focus */
a:focus,
button:focus {
    outline: 3px solid #ff6b35;
    outline-offset: 3px;
}

/* Responsive */
@media (max-width: 768px) {

    main {
        padding: 20px;
    }

    main > h1 {
        font-size: 36px;
        padding: 30px;
    }

    article {
        padding: 25px;
    }

    article h3 {
        font-size: 24px;
    }
}

article {
    position: relative;
    overflow: hidden;
}

article::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(
        90deg,
        #6d5dfc,
        #3d2cff,
        #6d5dfc
    );
}
/* Centre all apply buttons */
article p a[href*="apply"] {
    display: block;
    width: fit-content;
    margin: 25px auto;
    padding: 14px 28px;
  }
    .ref-number {
      font-weight: bold;
      color: #ff6b35;
    }

aside {
    float: right;
    width: 25%;
    margin-top: -2500px;     
    margin-right: -350px;      
    padding: 20px;
    border: 2px solid #4f46e5;
    border-radius: 8px;
    background-color: #f8f9ff;
    box-sizing: border-box;
    }


aside h2,
aside h3 {
    color: #4f46e5;
    margin-top: 0;
}

aside ul {
    padding-left: 20px;
}

aside li {
    margin-bottom: 10px;
}

/* This is a last minute change by Sammy so that the aside fits properly in the 
left margin on a normal 1080p laptop screen. It says 1470px instead of 1920px because 
windows scales things so you have to take that into account
*/
@media (min-width: 1470px) {
  aside {
    width: 25%;
    max-width: 200px;
    margin-right: -216px;
  }
}

/* Any screen than less 1470px (after scaling shenanigans) has the aside at the bottom*/
@media (max-width: 1469px) {
  aside {
    float: none;
    width: 100%;
    margin: 2rem 0 0;
  }
}

  </style>

</head>

<body>

  <!-- Header and menu: copy this block to every page -->
  <header>
<nav class="navbar">
                    <img src="img/logo.png" alt="logo" width="100">

                    <a href="index.html">Home</a>
                    <a href="jobs.html" aria-current="page">Jobs</a>
                    <a href="apply.html">Apply</a>
                    <a href="about.html">About</a>
                    <form class = "searchbar">
                      <!--The label is for screenreaders only because the background image (a search icon) and placeholder text already indicate the purpose of the field.-->
                      <label for="search" class="for-screenreader">Search bar</label>
                      <input type="text" id="search" name="search" placeholder="Search for something..." />
                      <label for="go" class="for-screenreader">Submit Search</label>
                      <input type="submit" id ="go" value="Go"/>
                    </form>
            </nav>
  </header>

  <!-- Banner at the top of the page -->


  <main id="main">
  <section class="banner" aria-labelledby="careers">
    <h2 id="careers">Careers at MatchFit</h2>
    <p>Help us build the websites and apps that keep community sport moving.</p>
  </section>
    <!-- Main content on the left -->
    <div class="content">

      <section id="intro" aria-labelledby="intro-header">
        <h2 id="intro-header">Join our digital team</h2>
        <p>
          MatchFit runs club memberships, event registration and fitness
          tracking for community sports clubs, coaches and their members.
          Our digital team builds the tools they use every week, and we are
          hiring for two roles.
        </p>
        <!-- Inline CSS example (assessment requirement) -->
        <p style="font-weight: bold;">Applications for both roles close on 30 November 2026.</p>
      </section>

      <section id="vacancies" aria-labelledby="vacancies-header">
        <h2 id="vacancies-header">Current vacancies</h2>

       <?php foreach ($jobs as $row) { ?>
  <article class="job">
    <h3><?php echo $row["title"]; ?></h3>
    <p><?php echo $row["description"]; ?></p>
  </article>
<?php } ?>
      </section>

    </div>

    <!-- Aside: floated right by the CSS, 25% wide -->
    <aside id="jobs-aside">
      <h2>How to apply</h2>
      <ol>
        <li>Pick the role that suits you.</li>
        <li>Note its five-character reference number.</li>
        <li>Fill in the form on the <a href="apply.html">Apply page</a>.</li>
        <li>We reply within two weeks.</li>
      </ol>
      <h3>Everyone is welcome</h3>
      <p>
        We encourage applications from Aboriginal and Torres Strait Islander
        peoples. Email us if you would like a chat before you apply.
      </p>
    </aside>

  </main>

        <footer>
            <nav class = "footer">
                <h2 class = "contact-us">Contact us:</h2>
                <ul class = "contact">
                    <li><a class = "footer-link" href="https://somting.atlassian.net/jira/software/projects/WP/boards/2">Jira</a></li>
                    <li><a class = "footer-link" href="https://github.com/sammyshu/web-project-part-1">Github</a></li>
                    <li><a class = "footer-link" href="https://sammyshu.github.io/web-project-part-1/">Live site</a></li>
                    <li><a class = "footer-link" href="mailto:info@matchfit.com">Email</a></li>
                </ul>
            <p class="footer-acknowledgement">
                <strong>Acknowledgement of Country:</strong> MatchFit Sports acknowledges the
                Traditional Custodians of the lands on which we work and train.
                We are committed to making sport welcoming for Aboriginal and Torres Strait
                Islander peoples, and we encourage applications from First Nations candidates
                for every role we advertise.
            </p>
            <p>&copy; 2026 MatchFit Sports. All rights reserved. Group7's project for COS10026.</p>
            </nav>
        </footer>
</body>
</html>