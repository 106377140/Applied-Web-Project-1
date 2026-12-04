
<?php
#Prevent direct access to this page
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: apply.php");
    exit();
}

#Include database connection
require_once("settings.php");

#Sanitise user input
function clean_input($data) {
    if (!is_string($data)) {
        return "";
    }

    $data = trim($data);
    $data = stripslashes($data);

    return $data;
}

#Retrieve application form data
$jobref = clean_input($_POST["jobref"] ?? "");
$firstname = clean_input($_POST["firstname"] ?? "");
$lastname = clean_input($_POST["lastname"] ?? "");
$dob = clean_input($_POST["dob"] ?? "");
$gender = clean_input($_POST["gender"] ?? "");
$address = clean_input($_POST["address"] ?? "");
$suburb = clean_input($_POST["suburb"] ?? "");
$state = clean_input($_POST["state"] ?? "");
$postcode = clean_input($_POST["postcode"] ?? "");
$email = clean_input($_POST["email"] ?? "");
$phone = clean_input($_POST["phone"] ?? "");
$otherskills = clean_input($_POST["otherskills"] ?? "");

#retrieve selected skills
$skills = $_POST["skills"] ?? [];

#Array to store validation errors
$errors = [];

#Display application result
function show_result($success, $errors = [], $eoi_number = null) {
    $pageTitle = "Application Result";
    $currentPage = "apply.php";

    include "header.inc";
    ?>
    </head>

    <?php include "nav.inc"; ?>

    <main class="eoi-result-page">

        <section class="eoi-result-card">

            <?php if ($success): ?>

                <div class="eoi-icon eoi-success">&#10003;</div>

                <h2>Application Submitted Successfully!</h2>

                <p>Thank you for applying to TechSync.</p>

                <div class="eoi-reference">
                    <p>Your EOI Reference Number</p>

                    <strong>
                        #<?= htmlspecialchars(
                            str_pad((string)$eoi_number, 4, "0", STR_PAD_LEFT)
                        ) ?>
                    </strong>

                    <p>Application Status: <b>New</b></p>
                </div>

                <a href="index.php" class="eoi-button">
                    Return to Home Page
                </a>

            <?php else: ?>

                <div class="eoi-icon eoi-error">!</div>

                <h2>Application Submission Failed</h2>

                <p>Please correct the following errors:</p>

                <ul class="eoi-error-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>

                <a href="apply.php" class="eoi-button">
                    Return to Application Form
                </a>

            <?php endif; ?>

        </section>

    </main>

    <?php
    include "footer.inc";
}



#Validate job reference number
$valid_jobrefs = ['FED01', 'UXD02'];

if (!in_array($jobref, $valid_jobrefs, true)) {
    $errors[] = "Invalid job reference. Please select an available job.";
}
#Validate job reference number
$valid_jobrefs = ['FED01', 'UXD02'];

if (!in_array($jobref, $valid_jobrefs, true)) {
    $errors[] = "Invalid job reference. Please select an available job.";
}

#Validate first name
if (!preg_match('/^[A-Za-z]{1,20}$/', $firstname)) {
    $errors[] = "First name must contain 1 to 20 letters.";
}

#validate last name
if (!preg_match('/^[A-Za-z]{1,20}$/', $lastname)) {
    $errors[] = "Last name must contain 1 to 20 letters.";
}

#validate date of birth
$birthdate = DateTime::createFromFormat('!d/m/Y', $dob);

if (!$birthdate || $birthdate->format('d/m/Y') !== $dob) {
    $errors[] = "Date of birth must be a valid date in DD/MM/YYYY format.";
} else {
    $today = new DateTime('today');
    $age = $birthdate->diff($today)->y;

    if ($birthdate > $today || $age < 15 || $age > 80) {
        $errors[] = "Applicant must be between 15 and 80 years old.";
    }
}

# Validate gender
if (!in_array($gender, ['male', 'female', 'other'], true)) {
    $errors[] = "Please select a valid gender.";
}

#Validate street address
if ($address === "" || mb_strlen($address) > 40) {
    $errors[] = "Street address is required and must not exceed 40 characters.";
}

# Validate suburb
if ($suburb === "" || mb_strlen($suburb) > 40) {
    $errors[] = "Suburb is required and must not exceed 40 characters.";
}

#Validate state
$valid_states = [
    'VIC', 'NSW', 'QLD', 'NT',
    'WA', 'SA', 'TAS', 'ACT'
];

if (!in_array($state, $valid_states, true)) {
    $errors[] = "Please select a valid state.";
}

#Validate postcode
if (!preg_match('/^[0-9]{4}$/', $postcode)) {
    $errors[] = "Postcode must contain exactly 4 digits.";
} elseif (in_array($state, $valid_states, true)) {
    $postcode_prefixes = [
        'VIC' => ['3', '8'],
        'NSW' => ['1', '2'],
        'QLD' => ['4', '9'],
        'NT'  => ['0'],
        'WA'  => ['6'],
        'SA'  => ['5'],
        'TAS' => ['7'],
        'ACT' => ['0', '2']
    ];

    if (!in_array($postcode[0], $postcode_prefixes[$state], true)) {
        $errors[] = "Postcode does not match the selected state.";
    }
}

#Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)
    || strlen($email) > 255) {
    $errors[] = "Please enter a valid email address.";
}

#Validate phone number
if (!preg_match('/^[0-9]{8,12}$/', $phone)) {
    $errors[] = "Phone number must contain 8 to 12 digits.";
}

#Validate valid skills
$valid_skills = ['HTML', 'CSS', 'Python', 'SQL'];
#Require at least one skill
if (empty($skills)) {
    $errors[] = "Please select at least one technical skill.";
}

if (!is_array($skills)) {
    $errors[] = "Invalid skills selection.";
} else {
    foreach ($skills as $skill) {
        if (!in_array($skill, $valid_skills, true)) {
            $errors[] = "Invalid skill selected.";
            break;
        }
    }
}

#Display validation errors

#Display validation errors
if (!empty($errors)) {
    show_result(false, $errors);
    exit();
}

#Convert date of birth 
$dob = $birthdate->format('Y-m-d');

#Convert selected skills array into a string
$skills_string = implode(", ", array_unique($skills));


#Insert application into the EOI table
try {
    if (!isset($conn) || !$conn) {
        throw new RuntimeException("Database connection failed.");
    }

    $conn->set_charset("utf8mb4");

    #Insert application into the EOI table
try {
    if (!isset($conn) || !$conn) {
        throw new RuntimeException("Database connection failed.");
    }

    $conn->set_charset("utf8mb4");

    $sql = "INSERT INTO eoi (
                jobref, firstname, lastname, dob,
                gender, address, suburb, state,
                postcode, email, phone, skills, otherskills
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssssssssss",
        $jobref,
        $firstname,
        $lastname,
        $dob,
        $gender,
        $address,
        $suburb,
        $state,
        $postcode,
        $email,
        $phone,
        $skills_string,
        $otherskills
    );

    $stmt->execute();

    #Retrieve the automatically generated EOI number
    $eoi_number = $stmt->insert_id;

    $stmt->close();
    $conn->close();

} catch (Exception $error) {
    error_log($error->getMessage());

    show_result(false, [
        "Unable to save your application. Please try again later."
    ]);

    exit();
}

#Display successful submission
show_result(true, [], $eoi_number);

    $sql = "INSERT INTO eoi (
                jobref, firstname, lastname, dob,
                gender, address, suburb, state,
                postcode, email, phone, skills, otherskills
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssssssssss",
        $jobref,
        $firstname,
        $lastname,
        $dob,
        $gender,
        $address,
        $suburb,
        $state,
        $postcode,
        $email,
        $phone,
        $skills_string,
        $otherskills
    );

    $stmt->execute();

    #Retrieve the automatically generated EOI number

    $eoi_number = $stmt->insert_id;

    $stmt->close();
    $conn->close();


} catch (Exception $error) {
    error_log($error->getMessage());

    show_result(false, [
        "Unable to save your application. Please try again later."
    ]);

    exit();
}

#Display successful submission
show_result(true, [], $eoi_number);


