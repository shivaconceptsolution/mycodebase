<?php
include("header.php");
include('config.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


// -------------------------------------------------
// 1. Adjust this path depending on your folder
// -------------------------------------------------
// If you extracted "PHPMailer-master" folder:
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';


// -------------------------------------------------
// 2. Create mail instance
// -------------------------------------------------
$mail = new PHPMailer(true);


// ===== Helper Functions =====

function getCategories($pdo) {
    return $pdo->query('SELECT * FROM categories')->fetchAll(PDO::FETCH_ASSOC);
}

function getBranch($pdo) {
    return $pdo->query('SELECT * FROM branch')->fetchAll(PDO::FETCH_ASSOC);
}

function getCourse($pdo) {
    return $pdo->query('SELECT * FROM course')->fetchAll(PDO::FETCH_ASSOC);
}


$categories = getCategories($pdo);
$branch = getBranch($pdo);
$course = getCourse($pdo);
$message = '';


// ===== Form Submit Logic =====

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name        = $_POST['name'];
    $email       = $_POST['email'];
    $mobile      = $_POST['mobile'];
    $password    = $_POST['password'];
    $cpassword   = $_POST['cpassword'];
    $dateOfBirth = $_POST['date_of_birth'];
    $categoryId  = $_POST['categoryId'];
    $experience  = $_POST['experience'];

    $type        = 'external';
    $branch      = 'nothing';
    $course      = $_POST['cname'];

            // ======================================================
            // DATE OF BIRTH
        // ======================================================

        $dateOfBirthObj = DateTime::createFromFormat(
            'Y-m-d',
            $dateOfBirth
        );

        if (!$dateOfBirthObj) {

            $message = 'Please enter a valid date of birth.';

        } else {

            $today = new DateTime();
            $age = $today->diff($dateOfBirthObj)->y;


            // ==================================================
            // CHECK EXISTING USER
            // ==================================================

            $stmt = $pdo->prepare(
                "SELECT * FROM register
                 WHERE mobile = :mobile
                 OR email = :email"
            );

            $stmt->execute([
                'mobile' => $mobile,
                'email'  => $email
            ]);


            if ($stmt->rowCount() > 0) {

                $message = 'User already registered!';

            } else {


                    // ==============================================
                    // DATABASE INSERT
                    // ==============================================

                    $sql = "INSERT INTO register
                    (
                        name,
                        email,
                        mobile,
                        password,
                        date_of_birth,
                        catagory,
                        experience,
                        type,
                        branch,
                        course,
                        photo
                    )
                    VALUES
                    (
                        :name,
                        :email,
                        :mobile,
                        :password,
                        :date_of_birth,
                        :categoryId,
                        :experience,
                        :type,
                        :branch,
                        :course,
                        :photo
                    )";


                    $stmt = $pdo->prepare($sql);


                    $stmt->execute([

                        ':name'          => $name,
                        ':email'         => $email,
                        ':mobile'        => $mobile,
                        ':password'      => $password,
                        ':date_of_birth' => $dateOfBirthObj->format('Y-m-d'),
                        ':categoryId'    => $categoryId,
                        ':experience'    => $experience,
                        ':type'          => $type,
                        ':branch'        => $branch,
                        ':course'        => $course,
                        ':photo'         => ''

                    ]);


                    // ==============================================
                    // PHPMailer SMTP
                    // ==============================================

                    $mail->isSMTP();

                    // Hostinger SMTP server
                    $mail->Host = 'smtp.hostinger.com';

                    // Enable authentication
                    $mail->SMTPAuth = true;

                    // Your domain email
                    $mail->Username = 'hr@technokri.com';

                    // Your email password
                    $mail->Password = 'Goli@$1235';

                    // Encryption: STARTTLS
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

                    // Port
                    $mail->Port = 587;


                    // ==============================================
                    // Sender
                    // ==============================================

                    $mail->setFrom(
                        'hr@technokri.com',
                        'technokri HR'
                    );


                    // ==============================================
                    // Receiver
                    // ==============================================

                    $mail->addAddress(
                        "shivaconceptsolution@gmail.com",
                        "TECHNOKRI REG ALERT"
                    );

                    $mail->addCC(
                        "shivaconceptsolution50@gmail.com",
                        "Admin Team"
                    );


                    // Optional Reply-To
                    $mail->addReplyTo(
                        'shivaconceptsolution@gmail.com',
                        'technokri HR'
                    );


                    // ==============================================
                    // Email Content
                    // ==============================================

                    $mail->isHTML(true);

                    $mail->Subject =
                        'NEW USER REGISTERED in technokri';

                    $mail->Body = "
                        Hello Name is $name,<br><br>

                        Email id is : $email<br><br>

                        Contact no is $mobile<br><br>

                        Course is $course.
                    ";

                    $mail->AltBody =
                        'Hello from TECHNOKRI! This is a plain text version of the email.';


                    // ==============================================
                    // SEND EMAIL
                    // ==============================================

                    if ($mail->send()) {

                        echo "<script>
                                alert('✅ Reg successfully!!');
                                window.location='userlogin.php';
                              </script>";

                    } else {

                        echo "<script>
                                alert('❌ Reg Not successfully!!');
                                window.location='regitration_page.php';
                              </script>";
                    }


            }

        }

}
?>


<style>

.tnk-register-wrapper{
    margin-top:100px;
    min-height:100vh;
    display:flex;
    align-items:center;
    background:linear-gradient(135deg,#0f172a,#1e293b);
    padding:40px 20px;
}

.tnk-register-container{
    max-width:1200px;
    width:100%;
    margin:auto;
    display:grid;
    grid-template-columns:1fr 1fr;
    border-radius:30px;
    overflow:hidden;
    box-shadow:0 40px 100px rgba(0,0,0,0.3);
}


/* ================= LEFT SIDE ================= */

.tnk-register-left{
    background:linear-gradient(135deg,#2563eb,#7c3aed);
    padding:80px 60px;
    color:white;
    display:flex;
    align-items:center;
}

.tnk-register-left h1{
    font-size:42px;
    font-weight:800;
    margin-bottom:20px;
}

.tnk-register-left p{
    margin-bottom:30px;
    line-height:1.6;
}

.tnk-register-left ul{
    list-style:none;
    padding:0;
}

.tnk-register-left ul li{
    margin-bottom:12px;
}


/* ================= RIGHT SIDE ================= */

.tnk-register-right{
    background:#f8fafc;
    padding:60px 50px;
}

.tnk-register-card{
    background:white;
    padding:50px 40px;
    border-radius:24px;
    box-shadow:0 20px 50px rgba(15,23,42,0.08);
}

.tnk-register-card h3{
    text-align:center;
    font-size:26px;
    font-weight:800;
    margin-bottom:30px;
}


/* Inputs */

.form-control,
.form-select{
    width:100%;
    padding:14px 16px;
    border-radius:14px;
    border:1px solid #e2e8f0;
    margin-bottom:20px;
    transition:0.3s;
}

.form-control:focus,
.form-select:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 3px rgba(37,99,235,0.15);
    outline:none;
}

.form-label{
    font-weight:600;
    font-size:14px;
    margin-bottom:6px;
    display:block;
}

.row{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}

.col-md-6{
    flex:0 0 calc(50% - 10px);
}

.col-12{
    width:100%;
}

.text-center{
    text-align:center;
}


/* Button */

.btn-register{
    padding:14px 40px;
    border-radius:50px;
    background:linear-gradient(90deg,#2563eb,#4f46e5);
    border:none;
    color:white;
    font-weight:700;
    cursor:pointer;
    transition:0.3s;
}

.btn-register:hover{
    transform:translateY(-4px);
    box-shadow:0 15px 40px rgba(79,70,229,0.4);
}


/* Alert */

.tnk-alert{
    background:#dbeafe;
    padding:12px;
    border-radius:12px;
    margin-bottom:20px;
    text-align:center;
}


/* Responsive */

@media(max-width:992px){

    .tnk-register-container{
        grid-template-columns:1fr;
    }

    .tnk-register-left{
        padding:50px 30px;
        text-align:center;
    }

    .tnk-register-right{
        padding:40px 25px;
    }

    .col-md-6{
        flex:0 0 100%;
    }

}

</style>


<section class="tnk-register-wrapper">

<div class="tnk-register-container">


    <!-- LEFT PANEL -->

    <div class="tnk-register-left">

        <div>

            <h1>Join TechNokri</h1>

            <p>
                Discover verified tech jobs and connect directly
                with trusted companies.
            </p>

            <ul>

                <li>✔ Verified Job Leads</li>
                <li>✔ Direct HR Connections</li>
                <li>✔ Internship Opportunities</li>
                <li>✔ Career Support</li>

            </ul>

        </div>

    </div>


    <!-- RIGHT PANEL -->

    <div class="tnk-register-right">


        <?php if (!empty($message)) : ?>

            <div class="tnk-alert">
                <?= htmlspecialchars($message); ?>
            </div>

        <?php endif; ?>


        <div class="tnk-register-card">

            <h3>Create Your Account</h3>


            <form
                method="POST"
            >

                <div class="row">


                    <div class="col-md-6">

                        <label class="form-label">
                            Full Name
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="name"
                            required
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            name="email"
                            required
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Mobile
                        </label>

                        <input
                            type="tel"
                            class="form-control"
                            name="mobile"
                            maxlength="10"
                            required
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            name="password"
                            required
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            class="form-control"
                            name="cpassword"
                            required
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Date of Birth
                        </label>

                        <input
                            type="date"
                            class="form-control"
                            name="date_of_birth"
                            required
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Technology
                        </label>

                        <select
                            name="categoryId"
                            id="categorySelect"
                            class="form-select"
                            onchange="selectCourse()"
                            required
                        >

                            <option value="">
                                Choose Technology
                            </option>

                            <?php foreach ($categories as $category): ?>

                                <option
                                    value="<?= $category['category_id'] ?>"
                                >
                                    <?= htmlspecialchars(
                                        $category['category_name']
                                    ) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>


                        <input
                            type="hidden"
                            name="cname"
                            id="cname"
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Experience
                        </label>


                        <select
                            name="experience"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Select Experience
                            </option>

                            <?php

                            try {

                                $stmt = $pdo->query(
                                    'SELECT title FROM experience'
                                );

                                while (
                                    $row = $stmt->fetch(
                                        PDO::FETCH_ASSOC
                                    )
                                ) {

                                    echo "<option value='" .
                                        htmlspecialchars(
                                            $row['title']
                                        ) .
                                        "'>" .
                                        htmlspecialchars(
                                            $row['title']
                                        ) .
                                        "</option>";
                                }

                            } catch (PDOException $e) {

                                echo "<option>
                                        Error loading
                                      </option>";

                            }

                            ?>

                        </select>

                    </div>


                    <div class="col-12 text-center">

                        <button
                            type="submit"
                            class="btn-register"
                        >
                            Register
                        </button>

                    </div>


                </div>

            </form>

        </div>

    </div>

</div>

</section>


<script>

function selectCourse()
{
    var select =
        document.getElementById("categorySelect");

    var selectedText =
        select.options[select.selectedIndex].text;

    document.getElementById("cname").value =
        selectedText;

    //alert("Selected value is: " + selectedText);
}

</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<script>

document.addEventListener(
    'DOMContentLoaded',
    function()
    {

        const msg =
            document.getElementById('messageAlert');

        if (
            msg &&
            msg.textContent.trim() !== ''
        ) {

            msg.style.display = 'block';

            setTimeout(
                () => msg.style.display = 'none',
                5000
            );

        }

    }
);

</script>


<?php include('footer.php'); ?>