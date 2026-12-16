<?php
require __DIR__ . '/../config/connection.php';
// Ensure session is started when this file is included directly
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
// login

if (isset($_POST['signin'])) {
    $email = trim($_POST['email'] ?? '');
    $pw = $_POST['password'] ?? '';

    // prepare statement to fetch user
    $signin = $conn->prepare("SELECT * FROM `users` WHERE email=?");
    $signin->bind_param("s", $email);
    if ($signin->execute()) {
        $rows = $signin->get_result();
        if ($rows->num_rows > 0) {
            $row = $rows->fetch_assoc();
            $hashed_password = $row['password'];
            if (password_verify($pw, $hashed_password)) {
                $uid = $row['uid'];
                $role = $row['user'];
                $_SESSION['uid'] = $uid;
                $_SESSION['role'] = $role;
                header("Location: dashboard.php");
                exit();
            } else {
                $err = "Invalid username or password.";
            }
        } else {
            $err = "Invalid username or password.";
        }
    } else {
        $err = "Invalid username or password.";
    }

    // expose $err to including scope (index.php expects $err)
    if (!isset($err)) {
        $err = '';
    }
}

// sub admin registration



// banner funtions ********************
// $listallBanners=listBanners($conn);
// if(isset($_POST['create_banner'])){
//     $title=validate_input(ucwords($_POST['banner_title']));
//     $banner=$_FILES['banner_image']['name'];
//     createBanner($title, $banner, $conn);
//     header("location:banner_create.php");
// }
// if(isset($_POST['update_banner'])){
//     $banner_id=validate_input($_GET['bane']);
//     $title=validate_input(ucwords($_POST['banner_title']));
//     $banner=$_FILES['banner_image']['name'];
//     updateBanner($title, $banner,$banner_id, $conn);
//     header("location:banner_create.php");
// }
// if(isset($_GET['bane'])){
//     $banner_id=validate_input($_GET['bane']);
//     $banner=singleBanner($conn,$banner_id);
// }
// if(isset($_GET['band'])){
//     $banner_id=validate_input($_GET['band']);
//     deleteBanner($conn,$banner_id);
//     header("location:../banner_create.php");


// }

// end banner *********************

// scrolling message ***************
// $listAllMessages=listMessages($conn);
// if(isset($_POST['create_msg'])){
//     $scroll_msg=validate_input(ucwords($_POST['scrolling_text']));
//     createMessage($scroll_msg,$conn);
//     header("location:scrolling.php");

// }
// if(isset($_POST['update_msg'])){
//     $id=$_GET['sce'];
//     $scroll_msg=validate_input(ucwords($_POST['scrolling_text']));
//     updateMessage($id,$scroll_msg,$conn);
//     header("location:scrolling.php");

// }
// if(isset($_GET['sce'])){
//      $id=$_GET['sce'];
//      $singleMsg=singleMessage($id,$conn);     
     
// }
// if(isset($_GET['scd'])){
//      $id=$_GET['scd'];
//      deleteMessage($id,$conn);
//      header("location:../scrolling.php");

// }

// end scrolling message ***********


//dashboard quick stats *******************
$total_bookings=countBookings($conn);
// $total_menu=countMenu($conn);
// $total_banners=countBanners($conn);
$dashboardbookings=dashboardBookings($conn);
// end dashboard quick stats ***************************

// booking funtions ******************
$listalBookings=listBookings($conn);

if(isset($_GET['success'])){
    $id=$_GET['success'];
    $st='1';
    $check=verifiedPayment($conn,$id,$st);
     header("location:booking_list.php");


}
if(isset($_GET['fail'])){
    $id=$_GET['fail'];
    $st='2';
    $checkfail=failedPayment($conn,$id,$st);
    header("location:booking_list.php");
}


// end menu functions ******************

//**************** function goes here ************* */

// validate inputs
function validate_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function sanitize_description($description) {
    // Example: Remove any HTML tags
    return strip_tags($description);
}


// menu functions *********************
function listBookings($conn){
    $list="SELECT * FROM `upi_payment` order by id desc ";
    $bookingList=$conn->query($list);
    return $bookingList;
}

function verifiedPayment($conn,$id,$st){    
    $verifypay="UPDATE `upi_payment` SET st=? WHERE id=?";
    $stmt=$conn->prepare($verifypay);
    $stmt->bind_param("si",$st,$id);
    $stmt->execute();
    return true;
   


}
function failedPayment($conn,$id,$st){   
    $failpay="UPDATE `upi_payment` SET st=? WHERE id=?";
    $stmt=$conn->prepare($failpay);
    $stmt->bind_param("si",$st,$id);
    $stmt->execute();
    return true;

}


// end menu functions *****************


// banner functions ********************
function listBanners($conn){
    $list="SELECT * FROM `banner` WHERE st=0 order by id desc";
    $bannerresult = $conn->query($list);
    return $bannerresult;

}
function singleBanner($conn,$banner_id){
    $selectsingleBanner="SELECT * FROM `banner` WHERE id=? and st=0";
    $stmt=$conn->prepare($selectsingleBanner);
    $stmt->bind_param("i",$banner_id);
    if($stmt->execute()){
        $singlebannerresult=$stmt->get_result();
        return $singlebannerresult->fetch_assoc();
    }
    else{
        return false;
    }

}
function createBanner($title, $banner, $conn){
     $target_dir = "../assets/banners/";
     $file_type = strtolower(pathinfo($banner, PATHINFO_EXTENSION));
     $allowed = ['jpg','jpeg','png','webp'];
      $img_name = uniqid().'.'.$file_type;

      $insertBanner="INSERT INTO `banner`(`title`, `image`, `created_at`, `updated_at`, `st`) VALUES(?,?,NOW(),NOW(),0)";
      $stmt=$conn->prepare($insertBanner);
      $stmt->bind_param("ss",$title,$img_name);
      if($stmt->execute()){
        if (in_array($file_type, $allowed)) {
        move_uploaded_file($_FILES['banner_image']['tmp_name'],$target_dir.$img_name);
        }
        return true;
      }
}
function updateBanner($title, $banner,$banner_id, $conn){
    
    $target_dir = "../assets/banners/";
    $file_type = strtolower(pathinfo($banner, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp'];
    $img_name = uniqid().'.'.$file_type;

    if(empty($banner)){
       
        $updateBanner="UPDATE `banner` SET `title`=?,`updated_at`=NOW() WHERE id=?";
        $stmt=$conn->prepare($updateBanner);
        $stmt->bind_param("si",$title,$banner_id);
    }
    else{
       
        $updateBanner="UPDATE `banner` SET `title`=?,`image`=?,`updated_at`=NOW() WHERE id=?";
        $stmt=$conn->prepare($updateBanner);
        $stmt->bind_param("ssi",$title,$img_name,$banner_id);
        if (in_array($file_type, $allowed)) {
        move_uploaded_file($_FILES['banner_image']['tmp_name'],$target_dir.$img_name);
        }
    }
    $stmt->execute();
    return true;

}
function deleteBanner($conn,$banner_id){
    $deleteBanner="DELETE FROM `banner` WHERE id=?";
    $stmt=$conn->prepare($deleteBanner);
    $stmt->bind_param("i",$banner_id);
    if($stmt->execute()){
        return true;
    }

}
// end banner functions ********************


// dashboard qucik stats functions ********************
function countBookings($conn){
    $count="SELECT COUNT(*) as total_bookings FROM `upi_payment`";
    $result=$conn->query($count);
    return $result->fetch_assoc()['total_bookings'];
}
// function countMenu($conn){
//     $count="SELECT COUNT(*) as total_dishes FROM `menu` WHERE st=0";
//     $result=$conn->query($count);
//     return $result->fetch_assoc()['total_dishes'];
// }
// function countBanners($conn){
//      $count="SELECT COUNT(*) as total_banners FROM `banner` WHERE st=0";
//     $result=$conn->query($count);
//     return $result->fetch_assoc()['total_banners'];

// }
function dashboardBookings($conn){
    $selectBooking="SELECT * FROM `upi_payment`   ORDER BY id DESC  LIMIT 3 OFFSET 0";
    $bookingList=$conn->query($selectBooking);
    return $bookingList;

}

// end dashboard qucik stats functions ********************


// scrolling functions *************************
// function listMessages($conn){
//     $allMessages="SELECT * FROM `marquee_info` WHERE st=0 order by id desc";
//     $messageresult=$conn->query($allMessages);
//     return $messageresult;

// }
// function createMessage($scroll_msg,$conn){
//     $createmsg="INSERT INTO `marquee_info`(`description`, `created_at`, `updated_at`, `st`) VALUES (?,now(),now(),0)";
//     $stmt=$conn->prepare($createmsg);
//     $stmt->bind_param('s',$scroll_msg);
//     if($stmt->execute()){
//         return true;        
//     }
// }
// function updateMessage($id,$scroll_msg,$conn){
//     $updatemsg="UPDATE `marquee_info` SET `description`=?,`updated_at`=now() WHERE `id`=?";
//     $stmt=$conn->prepare($updatemsg);
//     $stmt->bind_param("si",$scroll_msg,$id);
//     $stmt->execute();
//     return true;

// }
// function singleMessage($id,$conn){
//     $singleMsg="SELECT * FROM `marquee_info` WHERE id=?";
//     $stmt=$conn->prepare($singleMsg);
//     $stmt->bind_param("i",$id);
//     if($stmt->execute()){
//         $singlemsgResult=$stmt->get_result();
//         return $singlemsgResult->fetch_assoc();
//     }
//     else{
//         return false;
//     }


// }
// function deleteMessage($id,$conn){
//     $deleteMsg="DELETE FROM `marquee_info` WHERE id=?";
//     $stmt=$conn->prepare($deleteMsg);
//     $stmt->bind_param("i",$id);
//     $stmt->execute();
//     return true;

// }