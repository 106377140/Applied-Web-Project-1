<!-- header -->
<?php 
$pageTitle = "About Us";
$currentPage = "about.php";
include 'header.inc'; 
?>

<!-- embedded css -->
    <style>
        .about-main .acknowledgement-section {
            background-color: #f0f7f2;
            border-left: 5px solid #43866a;
        }

        .about-main .acknowledgement-section h2 {
            border-bottom-color: #c7e0d1;
        }
    </style>
</head>

<!-- nav section -->
<?php include 'nav.inc'; ?>

   
    <main class="about-page">
        <div class="about-main">
            <h1>Meet The Techsync Team!</h1>


            <aside class="about-aside">
                <h2 style="color: #2368a8;">Class Schedule</h2>
                <ul>
                    <li><strong>Unit:</strong> COS10026
                        <ul>
                            <li><strong>Class Day:</strong> Saturdays</li>
                            <li><strong>Class Time:</strong> 7:00 AM</li>
                        </ul>
                    </li>
                </ul>
            </aside>

            <section id="about-image-section">
                <figure class="about-figure">
                    <img src="images/Team_member.jpg" alt="Techsync team">
                    <figcaption>
                        <h2>The 4 Members</h2>
                    </figcaption>
                </figure>
            </section>



            <section>
                <h2>Member Contributions & Quotes</h2>
                <dl>
                    <dt><strong>Văn Gia Thụy</strong> <span class="student-id">ID: 106377140</span></dt>
                    <dd>
                        <p><strong>Contribution: </strong>Responsible for developing the Footer and the Home Page.</p>
                        <p><strong>Quote: </strong>"Thà muộn còn hơn không :)." -> <em>Translation: Better late than
                                never!</em></p>
                    </dd>

                    <dt><strong>Phạm Phước Văn</strong> <span class="student-id">ID: 106396530</span>
                    </dt>
                    <dd>
                        <p><strong>Contribution: </strong>Responsible for developing the Jobs Page.</p>
                        <p><strong>Quote: </strong>"Ăn là hạnh phúc." -> <em>Translation: Eating is happiness.</em></p>
                    </dd>
                    <dt><strong>Trần Thị Thùy Linh</strong> <span class="student-id">ID: 105953248</span>
                    </dt>
                    <dd>
                        <p><strong>Contribution: </strong>Responsible for developing the Apply Page.</p>
                        <p><strong>Quote: </strong>"Tự lo, tự vui." -> <em>Translation: Self-care? Self-joy</em>.</p>
                    </dd>
                    <dt><strong>Đông Thanh Gia Nguyên</strong> <span class="student-id">ID: 104977470</span>
                    </dt>
                    <dd>
                        <p><strong>Contribution: </strong>Responsible for developing the About Page.</p>
                        <p><strong>Quote: </strong>"Chịu thôi chứ sao giờ." -> <em>Translation: It is what it is.</em></p>
                    </dd>
                </dl>
            </section>

            
            <section>
                <div class="table-wrapper">
                    <table>
                        <caption>
                            <h2>Getting to Know the Techsync Team</h2>
                        </caption>

                        <thead>
                            <tr>
                                <th scope="col">Team Member</th>
                                <th scope="col">Interest</th>
                                <th scope="col">Fun Fact</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td class="team-member"><strong>Văn Gia Thuỵ</strong></td>
                                <td>Cybersecurity and Animation</td>
                                <td>Has 2 cats named Uma and Ursa.</td>
                            </tr>

                            <tr>
                                <td class="team-member"><strong>Phạm Phước Văn</strong></td>
                                <td>Programming and problem-solving</td>
                                <td>Likes solving coding challenges.</td>
                            </tr>

                            <tr>
                                <td class="team-member"><strong>Trần Thị Thuỳ Linh</strong></td>
                                <td>Design and digital creativity</td>
                                <td>Enjoys the ideation process.</td>
                            </tr>

                            <tr>
                                <td class="team-member"><strong>Đông Thanh Gia Nguyên</strong></td>
                                <td>Technology and web development</td>
                                <td>Enjoys learning new things at his own pace.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="acknowledgement-section" aria-labelledby="acknowledgement-heading">

                <h2 id="acknowledgement-heading">
                    Acknowledgement of Country
                </h2>

                <p>
                    We acknowledge the Traditional Custodians of the lands
                    on which we learn and work. We pay our respects to
                    Aboriginal and Torres Strait Islander Peoples, their
                    Elders past and present, and recognise their continuing
                    connection to land, waters and community.
                </p>
            </section>
        </div>


    </main>

<?php include 'footer.inc'; ?>