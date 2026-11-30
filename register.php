<?php

$first_name = $_POST["first_name"] ?? "";
$middle_name = $_POST["middle_name"] ?? "";
$last_name = $_POST["last_name"] ?? "";

$dob = $_POST["dob"] ?? "";
$gender = $_POST["gender"] ?? "";

$college = $_POST["college"] ?? "";
$usn = $_POST["usn"] ?? "";

$email = $_POST["email"] ?? "";
$phone = $_POST["phone"] ?? "";
$alternate_phone = $_POST["alternate_phone"] ?? "";

$course = $_POST["course"] ?? "";
$branch = $_POST["branch"] ?? "";
$semester = $_POST["semester"] ?? "";
$admission_year = $_POST["admission_year"] ?? "";

$address = $_POST["address"] ?? "";
$city = $_POST["city"] ?? "";
$state = $_POST["state"] ?? "";
$pincode = $_POST["pincode"] ?? "";

$parent_name = $_POST["parent_name"] ?? "";
$parent_phone = $_POST["parent_phone"] ?? "";

$blood_group = $_POST["blood_group"] ?? "";

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Registration Successful</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {

    font-family: "Segoe UI", Arial, sans-serif;

    min-height: 100vh;

    background:
        radial-gradient(
            circle at 15% 15%,
            rgba(255,255,255,0.08),
            transparent 25%
        ),
        radial-gradient(
            circle at 85% 85%,
            rgba(255,255,255,0.06),
            transparent 25%
        ),
        linear-gradient(
            135deg,
            #172033,
            #26344d,
            #34445f
        );

    padding: 40px 20px;
}


/* MAIN CARD */

.success-card {

    max-width: 1000px;

    margin: auto;

    background: rgba(255,255,255,0.97);

    border-radius: 25px;

    padding: 40px;

    box-shadow:
        0 25px 70px rgba(0,0,0,0.35);

    position: relative;

    overflow: hidden;
}


/* TOP LINE */

.success-card::before {

    content: "";

    position: absolute;

    top: 0;
    left: 0;

    width: 100%;
    height: 5px;

    background:
        linear-gradient(
            90deg,
            #6366f1,
            #8b5cf6,
            #ec4899
        );
}


/* SUCCESS ICON */

.success-icon {

    width: 75px;
    height: 75px;

    margin: auto;

    border-radius: 50%;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #dcfce7;

    color: #16a34a;

    font-size: 35px;

    box-shadow:
        0 10px 25px rgba(22,163,74,0.2);
}


/* TITLE */

h1 {

    text-align: center;

    color: #166534;

    margin-top: 18px;

    font-size: 30px;
}


.message {

    text-align: center;

    color: #64748b;

    margin-top: 8px;

    margin-bottom: 25px;
}


/* NAME */

.student-name {

    text-align: center;

    color: #312e81;

    font-size: 21px;

    font-weight: 700;

    margin-bottom: 30px;
}


/* SECTION */

.section {

    margin-top: 28px;
}


.section-title {

    display: flex;

    align-items: center;

    gap: 10px;

    color: #312e81;

    font-size: 18px;

    font-weight: 700;

    padding-bottom: 10px;

    margin-bottom: 15px;

    border-bottom: 2px solid #e2e8f0;
}


.section-title i {

    color: #6366f1;
}


/* DETAILS */

.details {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 14px;
}


.detail {

    padding: 15px;

    background: #f8fafc;

    border: 1px solid #e2e8f0;

    border-radius: 12px;
}


.detail-label {

    display: block;

    color: #64748b;

    font-size: 11px;

    font-weight: 700;

    text-transform: uppercase;

    margin-bottom: 5px;
}


.detail-value {

    display: block;

    color: #1e293b;

    font-size: 15px;

    font-weight: 600;

    word-break: break-word;
}


/* BUTTONS */

.buttons {

    display: flex;

    gap: 15px;

    margin-top: 35px;
}


.btn {

    flex: 1;

    padding: 14px;

    border-radius: 12px;

    text-align: center;

    text-decoration: none;

    font-weight: 600;

    border: none;

    cursor: pointer;

    font-size: 14px;
}


.back-btn {

    color: white;

    background:
        linear-gradient(
            135deg,
            #6366f1,
            #8b5cf6
        );
}


.print-btn {

    color: #334155;

    background: #e2e8f0;
}


/* FOOTER */

.footer {

    text-align: center;

    margin-top: 25px;

    color: #94a3b8;

    font-size: 12px;
}


/* MOBILE */

@media (max-width: 650px) {

    body {
        padding: 20px 12px;
    }

    .success-card {
        padding: 25px 18px;
    }

    .details {
        grid-template-columns: 1fr;
    }

    .buttons {
        flex-direction: column;
    }

    h1 {
        font-size: 24px;
    }
}

</style>

</head>


<body>

<div class="success-card">


    <!-- SUCCESS -->

    <div class="success-icon">
        ✓
    </div>


    <h1>
        Registration Successful!
    </h1>


    <p class="message">
        Your student registration has been submitted successfully.
    </p>


    <!-- FULL NAME -->

    <div class="student-name">

        <?php

        echo htmlspecialchars(
            trim(
                $first_name . " " .
                $middle_name . " " .
                $last_name
            )
        );

        ?>

    </div>



    <!-- =========================
         PERSONAL DETAILS
    ========================== -->

    <div class="section">

        <div class="section-title">

            <i class="fa-solid fa-user"></i>

            Personal Details

        </div>


        <div class="details">


            <div class="detail">

                <span class="detail-label">
                    First Name
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($first_name); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    Middle Name
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($middle_name); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    Last Name
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($last_name); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    Date of Birth
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($dob); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    Gender
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($gender); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    Blood Group
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($blood_group); ?>
                </span>

            </div>


        </div>

    </div>



    <!-- =========================
         ACADEMIC DETAILS
    ========================== -->

    <div class="section">

        <div class="section-title">

            <i class="fa-solid fa-building-columns"></i>

            Academic Details

        </div>


        <div class="details">


            <div class="detail">

                <span class="detail-label">
                    College Name
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($college); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    Student ID / USN
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($usn); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    Course
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($course); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    Branch / Department
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($branch); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    Semester
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($semester); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    Admission Year
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($admission_year); ?>
                </span>

            </div>


        </div>

    </div>



    <!-- =========================
         CONTACT DETAILS
    ========================== -->

    <div class="section">

        <div class="section-title">

            <i class="fa-solid fa-address-book"></i>

            Contact Details

        </div>


        <div class="details">


            <div class="detail">

                <span class="detail-label">
                    Email
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($email); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    Phone Number
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($phone); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    Alternate Phone
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($alternate_phone); ?>
                </span>

            </div>


        </div>

    </div>



    <!-- =========================
         ADDRESS
    ========================== -->

    <div class="section">

        <div class="section-title">

            <i class="fa-solid fa-location-dot"></i>

            Address Details

        </div>


        <div class="details">


            <div class="detail">

                <span class="detail-label">
                    Address
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($address); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    City
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($city); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    State
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($state); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    Pincode
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($pincode); ?>
                </span>

            </div>


        </div>

    </div>



    <!-- =========================
         PARENT DETAILS
    ========================== -->

    <div class="section">

        <div class="section-title">

            <i class="fa-solid fa-people-roof"></i>

            Parent / Guardian Details

        </div>


        <div class="details">


            <div class="detail">

                <span class="detail-label">
                    Parent / Guardian Name
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($parent_name); ?>
                </span>

            </div>


            <div class="detail">

                <span class="detail-label">
                    Parent / Guardian Phone
                </span>

                <span class="detail-value">
                    <?php echo htmlspecialchars($parent_phone); ?>
                </span>

            </div>


        </div>

    </div>



    <!-- BUTTONS -->

    <div class="buttons">

        <a href="index.html"
           class="btn back-btn">

            Register Another Student

        </a>


        <button
            onclick="window.print()"
            class="btn print-btn">

            Print Registration

        </button>

    </div>


    <div class="footer">

        © 2026 Student Registration Portal

    </div>


</div>

</body>

</html>