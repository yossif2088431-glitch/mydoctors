<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <!-- Animations -->
  <link rel="stylesheet" href="css/animations.css">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="css/create-account.css">

  <title>إنشاء حساب | eDoc</title>
</head>
<body>

<?php
session_start();
$_SESSION["user"]="";
$_SESSION["usertype"]="";
date_default_timezone_set('Asia/Kolkata');
$date = date('Y-m-d');
$_SESSION["date"]=$date;

include("connection.php");

if($_POST){
    $fname=$_SESSION['personal']['fname'];
    $lname=$_SESSION['personal']['lname'];
    $name=$fname." ".$lname;
    $address=$_SESSION['personal']['address'];
    $nic=$_SESSION['personal']['nic'];
    $dob=$_SESSION['personal']['dob'];

    $email=$_POST['newemail'];
    $tele=$_POST['tele'];
    $newpassword=$_POST['newpassword'];
    $cpassword=$_POST['cpassword'];

    if ($newpassword==$cpassword){
        $sqlmain= "select * from webuser where email=?;";
        $stmt = $database->prepare($sqlmain);
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows==1){
            $error='<p class="text-danger text-center">⚠️ البريد الإلكتروني موجود بالفعل.</p>';
        }else{
            $database->query("insert into patient(pemail,pname,ppassword,paddress,pnic,pdob,ptel) 
            values('$email','$name','$newpassword','$address','$nic','$dob','$tele');");
            $database->query("insert into webuser values('$email','p')");

            $_SESSION["user"]=$email;
            $_SESSION["usertype"]="p";
            $_SESSION["username"]=$fname;

            header('Location: patient/index.php');
        }
    }else{
        $error='<p class="text-danger text-center">⚠️ خطأ في تأكيد كلمة المرور. يرجى المحاولة مرة أخرى.</p>';
    }
}else{
    $error='';
}
?>

<!-- Background -->
<div class="signup-bg d-flex align-items-center justify-content-center vh-100">

  <!-- Create Account Card -->
  <div class="card signup-card shadow-lg p-4 animate__animated animate__fadeInDown">
    <div class="card-body">
      <h2 class="mb-3 fw-bold text-gradient"><i class="fa-solid fa-user-plus me-2"></i> إنشاء حساب</h2>
      <p class="text-muted">لا بأس، الآن قم بإنشاء حساب المستخدم الخاص بك.</p>

      <form action="" method="POST" class="mt-3">

        <!-- Email -->
        <div class="mb-3">
          <label class="form-label"><i class="fa-solid fa-envelope me-2"></i>البريد الإلكتروني</label>
          <input type="email" name="newemail" class="form-control input-text" placeholder="أدخل بريدك الإلكتروني" required>
        </div>

        <!-- Mobile -->
        <div class="mb-3">
          <label class="form-label"><i class="fa-solid fa-phone me-2"></i>رقم الهاتف</label>
          <input type="tel" name="tele" class="form-control input-text" placeholder="0712345678" pattern="[0]{1}[0-9]{9}" required>
        </div>

        <!-- Password -->
        <div class="mb-3">
          <label class="form-label"><i class="fa-solid fa-lock me-2"></i>كلمة المرور</label>
          <input type="password" name="newpassword" class="form-control input-text" placeholder="إنشاء كلمة مرور" required>
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
          <label class="form-label"><i class="fa-solid fa-lock me-2"></i>تأكيد كلمة المرور</label>
          <input type="password" name="cpassword" class="form-control input-text" placeholder="تأكيد كلمة المرور" required>
        </div>

        <!-- Error message -->
        <?php if(!empty($error)) echo $error; ?>

        <!-- Buttons -->
        <div class="d-flex justify-content-between mt-4">
          <button type="reset" class="btn btn-secondary w-45"><i class="fa-solid fa-rotate-left me-2"></i>إعادة تعيين</button>
          <button type="submit" class="btn btn-primary w-45"><i class="fa-solid fa-user-check me-2"></i>إنشاء حساب</button>
        </div>

        <!-- Already have account -->
        <p class="mt-3 small text-center">هل لديك حساب بالفعل؟ 
          <a href="login.php" class="fw-bold text-decoration-none">تسجيل الدخول</a>
        </p>

      </form>
    </div>
  </div>
</div>

</body>
</html>
