<?php


session_start();


if (!isset($_SESSION["applications"])) {
    $_SESSION["applications"] = [];
}


$positions = [
    "Web Developer",
    "Software Developer",
    "Backend Developer",
    "Graphic Designer",
    "Accountant",
    "Customer Service"
];

$educationOptions = [
    "High School",
    "Diploma",
    "Bachelor's Degree",
    "Master's Degree",
    "PhD"
];

$skillOptions = [
    "PHP",
    "MySQL",
    "HTML",
    "CSS",
    "JavaScript",
    "Python",
    "Node.js",
    "Git"
];


$errors = [];       // error kasta wuxuu ku kaydsan yahay magaca field-ka
$errMsg = "";
$successMsg = $_SESSION["flash"] ?? "";   // fariinta guusha ka dib redirect
unset($_SESSION["flash"]);



if (isset($_POST["clear"])) {
    $_SESSION["applications"] = [];
    $_SESSION["flash"] = "Table has been cleared.";

    header("Location: Assigment.php");   // ka hortag in refresh uu dib u diro
    exit;
}



if (isset($_POST["submit"])) {

    // Xogta ka qaado form-ka
    $fullname    = trim($_POST["fullname"] ?? "");
    $email       = trim($_POST["email"] ?? "");
    $phone       = trim($_POST["phone"] ?? "");
    $address     = trim($_POST["address"] ?? "");
    $position    = trim($_POST["position"] ?? "");
    $education   = trim($_POST["education"] ?? "");
    $experience  = trim($_POST["experience"] ?? "");
    $coverLetter = trim($_POST["coverLetter"] ?? "");
    $skills      = $_POST["skills"] ?? [];

   
    if (!is_array($skills)) {
        $skills = [];
    }
    $skills = array_values(array_intersect($skillOptions, $skills));


   
    if ($fullname === "") {
        $errors["fullname"] = "* Please fill full name field!";
    }

    if ($email === "") {
        $errors["email"] = "* Please fill email field!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "* Please enter a valid email!";
    }

    if ($phone === "") {
        $errors["phone"] = "* Please fill phone number!";
    }

    if ($address === "") {
        $errors["address"] = "* Please enter your address";
    }

    if ($position === "" || !in_array($position, $positions, true)) {
        $errors["position"] = "* Please select a position!";
    }

    // Education waa optional, laakiin haddii la doorto waa inuu liiska ku jiraa
    if ($education !== "" && !in_array($education, $educationOptions, true)) {
        $errors["education"] = "* Please select a valid education level!";
    }

    if ($coverLetter === "") {
        $errors["coverLetter"] = "* Please write a cover letter!";
    }


    // ---------- 2. YEARS OF EXPERIENCE (1 ama ka badan) ----------
    if ($experience === "") {
        $errors["experience"] = "* Please enter years of experience!";
    } elseif (!ctype_digit($experience)) {
        $errors["experience"] = "* Experience must be a whole number!";
    } elseif ((int) $experience < 1) {
        $errors["experience"] = "* Experience must be 1 year or more!";
    }


    // ---------- 3. SKILLS (ugu yaraan 2) ----------
    if (count($skills) < 2) {
        $errors["skills"] = "* Please select at least 2 skills!";
    }


    // ---------- NATIIJADA ----------
    if (!empty($errors)) {
        $errMsg = "Please correct the errors below.";
    } else {
        // Ku dar application-ka table-ka
        $_SESSION["applications"][] = [
            "fullname"    => $fullname,
            "email"       => $email,
            "phone"       => $phone,
            "address"     => $address,
            "position"    => $position,
            "education"   => $education,
            "experience"  => (int) $experience,
            "skills"      => implode(", ", $skills),
            "coverLetter" => $coverLetter
        ];

        $_SESSION["flash"] = "Job application submitted successfully!";

        header("Location: Assigment.php");
        exit;
    }
}



function old($field)
{
    return htmlspecialchars($_POST[$field] ?? "");
}


function showError($field)
{
    global $errors;
    return htmlspecialchars($errors[$field] ?? "");
}
