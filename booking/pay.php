<?php 
include 'db.php';

if(isset($_POST['pay'])){
    $name=validate_input($_POST['name']);
    $phone=validate_input($_POST['phone']);
    $email=filter_var($_POST['email'],FILTER_SANITIZE_EMAIL);
    $nakshatra=validate_input($_POST['nakshatra']);
    $address=validate_input($_POST['address']);
    $description=validate_input($_POST['sankalpam']);
    $amt=validate_input($_POST['amt']);
    $homam_pooja=validate_input($_POST['homam_pooja']);
    $receipt=$_FILES['payment']['name'];
    if(payments($conn,$name,$phone,$email,$nakshatra,$address,$description,$amt,$homam_pooja,$receipt)){
        echo "
        <script>
        alert('പേയ്‌മെന്റ് വിജയകരമായി പൂർത്തീകരിച്ചു');
        window.location.href='../index.html';
        </script>
        ";
    }
    else{
        echo "
         <script>
         console.log('failed');
         <script>
        ";
    }


}
// validate inputs
function validate_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function payments($conn,$name,$phone,$email,$nakshatra,$address,$description,$amt,$homam_pooja,$receipt){
     $target_dir = "../assets/";
    $target_file = $target_dir . basename($receipt);
    $dateTime = new DateTime();
    $uniqueimgId = date_timestamp_get($dateTime);

    $img_ext=strchr($receipt,'.');
    $file_type=pathinfo($receipt,PATHINFO_EXTENSION);
    if($file_type =="jpg" || $file_type == "png" || $file_type == "jpeg" || $file_type == "webp"){
        $img_name=$uniqueimgId.$img_ext;
        move_uploaded_file($_FILES["payment"]["tmp_name"], $target_dir.$img_name);
    }
    else{
        $img_name="";
    }
    $payment="INSERT INTO `upi_payment`( `name`, `phone`, `email`, `star`, `address`, `description`, `homam_pooja`, `amount`,`receipt`, `created_at`, `updated_at`, `st`) VALUES (?,?,?,?,?,?,?,?,?,now(),now(),0)";
    $stmt=$conn->prepare($payment);
    $stmt->bind_param("sssssssss",$name,$phone,$email,$nakshatra,$address,$description,$homam_pooja,$amt,$img_name);
    return $stmt->execute();

}