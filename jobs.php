<!--
    Jobs page - Techsync
    Author: Phạm Phước Văn
    Acknowledgement: GenAI (Gemini) was used to help create this page.
    The content was checked and edited by Phạm Phước Văn.
-->

<!-- header -->
<?php 
$pageTitle = "Jobs";
$currentPage = "jobs.php";
include 'header.inc'; 
?>

  <style>
    /* Embedded CSS for the Jobs page */
    .jobs-intro {
      margin-bottom: 30px;
    }

    .jobs-intro h2 {
      color: #2368a8;
    }

    .job-ref {
      color: #2368a8;
      font-weight: bold;
    }
  </style>
</head>

<!-- nav section -->
<?php include 'nav.inc'; ?>

  <!-- Main Content -->
  <main class="jobs-page">
    <!-- Jobs Introduction -->
    <section class="jobs-intro">
      <h2>Careers at Techsync</h2>

      <p>
        Techsync is growing and we are looking for people who enjoy building
        websites and want to learn with a friendly and supportive team.
      </p>

      <!-- Inline CSS -->
      <p style="color: #555">
        Read the job descriptions below and use the reference number when you
        submit your application.
      </p>
    </section>

    <!-- Why Join Us (Aside) -->
    <aside class="jobs-aside">
      <h3>Why Join Techsync?</h3>

      <ul>
        <li>Work from home two days a week</li>
        <li>Free training and online courses</li>
        <li>Support from experienced team members</li>
      </ul>

      <h3>Inclusive Employment</h3>

      <p>
        Techsync supports reconciliation. We encourage Aboriginal and Torres
        Strait Islander Peoples to apply for our positions, and we are happy
        to provide flexible arrangements for cultural and community
        responsibilities.
      </p>
    </aside>

    <div class="jobs-grid">
    <!-- Job 1: Front-End Web Developer -->
      <article class="job-section job-card">
        <div class="job-card-header">
          <div>
            <span class="job-category">DEVELOPMENT</span>
            <h3>Front-End Web Developer</h3>
            <p class="job-tagline">
              Build accessible and reponsive web experiences.
            </p>
          </div>

          <span class="job-reference-badge">FED01</span>
        </div>

        <div class="job-card-body">

        <!-- Job Description -->
          <section>
            <h4>Job Description</h4>

            <p>
              As a Front-End Web Developer, you will build and update websites for
              our clients using HTML and CSS. The websites must be easy to use and
              work well on both computers and mobile phones.
            </p>
          </section>

          <!-- Salary and Reporting Line -->
          <section>
            <h4>Salary and Reporting Line</h4>

            <p>Salary: $75,000 - $90,000 per year</p>
            <p>Reports to: Lead Front-End Developer</p>
          </section>

          <!-- Key Responsibilities -->
          <section>
            <h4>Key Responsibilities</h4>

            <ol>
              <li>Create web pages using HTML5 and CSS3</li>
              <li>Make sure all pages follow accessibility guidelines</li>
              <li>Test websites on different browsers and devices</li>
              <li>Work with the team and update tasks in Jira</li>
            </ol>
          </section>

          <!-- Requirements -->
          <section>
            <h4>Essential Requirements</h4>

            <ul>
              <li>Good knowledge of HTML and CSS</li>
              <li>Experience using Git and GitHub</li>
              <li>Basic understanding of web accessibility</li>
            </ul>

            <h4>Preferable Requirements</h4>

            <ul>
              <li>A degree in Information Technology</li>
              <li>Some experience with JavaScript</li>
            </ul>
          </section>

        </div>

        <footer class="job-card-footer">
          <a href="apply.php" class="apply-button">Apply for this Role &rarr;</a>
        </footer>
      </article>

      <!-- Job 2: UX/UI Designer -->
      <article class="job-section job-card">
        <div class="job-card-header">
          <div>
            <span class="job-category">DESIGN & USER EXPERIENCE</span>
            <h3>UX/UI Designer</h3>
            <p class="job-tagline">
              Design intuitive, inclusive and engaging digital experiences.
            </p>
          </div>

          <span class="job-reference-badge">UXD02</span>
        </div>

        <div class="job-card-body">
        <!-- Job Description -->
          <section>
            <h4>Job Description</h4>

            <p>
              As a UX/UI Designer, you will design the layout and look of our
              websites. You will make sure our designs are clear, simple and
              accessible for all users.
            </p>
          </section>

          <!-- Salary and Reporting Line -->
          <section>
            <h4>Salary and Reporting Line</h4>

            <p>Salary: $80,000 - $95,000 per year</p>
            <p>Reports to: Design Manager</p>
          </section>

          <!-- Key Responsibilities -->
          <section>
            <h4>Key Responsibilities</h4>

            <ol>
              <li>Create wireframes and designs using Figma</li>
              <li>Talk to users to understand what they need</li>
              <li>Work with developers to build the designs</li>
            </ol>
          </section>

          <!-- Requirements -->
          <section>
            <h4>Essential Requirements</h4>

            <ul>
              <li>A portfolio of design projects</li>
              <li>Experience using Figma or a similar tool</li>
            </ul>

            <h4>Preferable Requirements</h4>

            <ul>
              <li>Basic knowledge of HTML and CSS</li>
              <li>Experience designing for mobile devices</li>
            </ul>
          </section>

        </div>
        <footer class="job-card-footer">
          <a href="apply.php" class="apply-button">Apply for this Role &rarr;</a>
        </footer>
      </article>
    </div>
  </main>

<?php include 'footer.inc'; ?>