<?php 
$pageTitle = "Job Application";
$currentPage = "apply.php";
include 'header.inc'; 
?>

<!-- embedded css -->
    <style>
        .application-intro {
            text-align: center;
        }
    </style>

<!-- nav section -->
<?php include 'nav.inc'; ?>

    <main>

        <section class="application-intro">

            <h2>Job Application Form</h2>

            <p>
                Join our team! Complete the application form below.
            </p>

            <!-- Inline CSS -->
            <p style="color: #555;">
                Fields marked with * are required.
            </p>

        </section>

        <form action="process_eoi.php" method="post" class="application-form" novalidate>

            <!-- Job Reference -->
            <div class="form-group form-full">
                <label for="jobref">
                    Job Reference Number *
                </label>

                <small>Enter the 5-character reference shown on the Jobs page (e.g. FED01 or UXD02).</small>

                <input type="text" id="jobref" name="jobref" pattern="[A-Za-z0-9]{5}" maxlength="5"
                    title="Enter exactly 5 letters or numbers" required>
            </div>

            <!-- First Name -->
            <div class="form-group">
                <label for="firstname">
                    First Name *
                </label>

                <input type="text" id="firstname" name="firstname" maxlength="20" pattern="[A-Za-z]{1,20}"
                    title="Use letters only, maximum 20 characters" required>
            </div>

            <!-- Last Name -->
            <div class="form-group">
                <label for="lastname">
                    Last Name *
                </label>

                <input type="text" id="lastname" name="lastname" maxlength="20" pattern="[A-Za-z]{1,20}"
                    title="Use letters only, maximum 20 characters" required>
            </div>

            <!-- Date of Birth -->
            <div class="form-group form-full">
                <label for="dob">
                    Date of Birth *
                </label>

                <input type="text" id="dob" name="dob" 
                    placeholder="dd/mm/yyyy" 
                    inputmode="numeric"
                    pattern="(0[1-9]|[12][0-9]|3[01])/(0[1-9]|1[0-2])/[0-9]{4}" 
                    title="Enter date as dd/mm/yyyy"
                    required>
            </div>

            <!-- Gender -->
            <fieldset class="form-group">

                <legend>Gender *</legend>

                <label>
                    <input type="radio" name="gender" value="male" required>
                    Male
                </label>

                <label>
                    <input type="radio" name="gender" value="female">
                    Female
                </label>

                <label>
                    <input type="radio" name="gender" value="other">
                    Other
                </label>

            </fieldset>

            <!-- Street Address -->
            <div class="form-group">
                <label for="address">
                    Street Address *
                </label>

                <input type="text" id="address" name="address" maxlength="40" required>
            </div>

            <!-- Suburb -->
            <div class="form-group">
                <label for="suburb">
                    Suburb / Town *
                </label>

                <input type="text" id="suburb" name="suburb" maxlength="40" required>
            </div>

            <!-- State -->
            <div class="form-group">
                <label for="state">
                    State *
                </label>

                <select id="state" name="state" required>

                    <option value="">
                        Select your state
                    </option>

                    <option value="VIC">VIC</option>
                    <option value="NSW">NSW</option>
                    <option value="QLD">QLD</option>
                    <option value="NT">NT</option>
                    <option value="WA">WA</option>
                    <option value="SA">SA</option>
                    <option value="TAS">TAS</option>
                    <option value="ACT">ACT</option>

                </select>
            </div>

            <!-- Postcode -->
            <div class="form-group">
                <label for="postcode">
                    Postcode *
                </label>

                <input type="text" id="postcode" name="postcode" pattern="[0-9]{4}" maxlength="4" inputmode="numeric"
                    title="Enter exactly 4 digits" required>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">
                    Email Address *
                </label>

                <input type="email" id="email" name="email" required>
            </div>

            <!-- Phone -->
            <div class="form-group">
                <label for="phone">
                    Phone Number *
                </label>

                <input type="tel" id="phone" name="phone"
                    pattern="[0-9]{8,12}"
                    maxlength="12"
                    title="Enter 8 to 12 digits" required>
            </div>

            <!-- Skills -->
            <fieldset class="form-group">

                <legend>Technical Skills *</legend>

                <label>
                    <input type="checkbox" name="skills[]" value="HTML">
                    HTML
                </label>

                <label>
                    <input type="checkbox" name="skills[]" value="CSS">
                    CSS
                </label>

                <label>
                    <input type="checkbox" name="skills[]" value="Python">
                    Python
                </label>

                <label>
                    <input type="checkbox" name="skills[]" value="SQL">
                    SQL
                </label>

            </fieldset>

            <!-- Other Skills -->
            <div class="form-group form-full">

                <label for="otherskills">
                    Other Skills
                </label>

                <textarea id="otherskills" name="otherskills" 
                rows="5" 
                placeholder="Describe any additional skills"></textarea>

            </div>

            <!-- Buttons -->
            <div class="form-buttons">

                <button type="submit">
                    Submit Application
                </button>

                <button type="reset">
                    Reset Form
                </button>

            </div>

        </form>

    </main>

<?php include 'footer.inc'; ?>