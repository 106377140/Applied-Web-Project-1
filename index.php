<!-- header -->
<?php 
$pageTitle = "Home";
$currentPage = "index.php";
include 'header.inc'; 
?>

<!-- embedded css -->
    <style>
        body {
            background-image: linear-gradient(180deg, rgba(249, 251, 253, 1) 42%, rgba(186, 205, 224, 1) 100%);
        }
    </style>
</head>


<!-- nav section -->
<?php include 'nav.inc'; ?>


    <main class="home-page">

        <section style="display: flex; align-items: center; gap: 2rem;" class="home-section" id="intro-section"> <!-- Inline CSS -->
            <div class="home-intro-text">
                <h2>Streamlining Web Project Development!</h2>
                <p><strong>Techsync</strong> is a creative agency specializing in web design, branding, and digital
                    content services. We
                    provide our clients with a one-stop shop for all their online presence needs. With our own design,
                    marketing, and technical departments working in tandem, tailoring your virtual identity has never
                    been easier! </p>
            </div>
            <div class="home-intro-image">
                <img src="images/homeimage.png" alt="A blue motherboard">
            </div>
        </section>

        <section class="home-section" id="table-section">
            <h2>Delivering The Best, As Fast As Possible!</h2>
            <div class="table-wrapper">
                <table>
                    <caption>Estimated project delivery time for each services and department.</caption>
                    <thead>
                        <tr>
                            <th scope="col">Department</th>
                            <th scope="col">Services</th>
                            <th scope="col">Average Timeline</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td rowspan="3" class="department"><strong>Design</strong>
                            <td>Visual Research</td>
                            <td>3 to 7 Days</td>
                        </tr>
                        <tr>
                            <td>Concept Ideation</td>
                            <td>1 to 2 Weeks</td>
                        </tr>
                        <tr>
                            <td>Visual Development</td>
                            <td>2 to 3 Weeks</td>
                        </tr>
                        <tr>

                            <td rowspan="2" class="department"><strong>Marketing</strong></td>
                            <td>Competitor Benchmarking</td>
                            <td>1 Week</td>
                        </tr>
                        <tr>
                            <td>Search Engine Optimization (SEO)</td>
                            <td>1 Week</td>
                        </tr>
                        <tr>
                            <td rowspan="4" class="department"><strong>Technical</strong></td>
                            <td>Development & Coding</td>
                            <td rowspan="2">2 to 3 Weeks</td>
                        </tr>
                        <tr>
                            <td>UI & UX</td>
                        </tr>
                        <tr>
                            <td>Launch & Deployment</td>
                            <td>1 Week</td>
                        </tr>
                        <tr>
                            <td>Managed IT Services</td>
                            <td>According to Contract</td>
                        </tr>
                        <tr>
                            <th colspan="3">
                                Average Delivery Time: 8 to 16 Weeks
                            </th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

    </main>

<?php include 'footer.inc'; ?>