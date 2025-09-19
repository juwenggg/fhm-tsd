<?php 
session_start();
include_once 'config.php';
$fname=mysqli_real_escape_string($conn,$_POST['fname']);
$lname=mysqli_real_escape_string($conn,$_POST['lname']);
$email=mysqli_real_escape_string($conn,$_POST['email']);
$password=mysqli_real_escape_string($conn,$_POST['password']);

if(!empty($fname) && !empty($lname) && !empty($email) && !empty($password)){
    if(filter_var($email,FILTER_VALIDATE_EMAIL)){
        $sql=mysqli_query($conn,"SELECT email FROM users WHERE email = '$email'");
        if(mysqli_num_rows($sql)>0){
            echo "This $email already exists in the database";
        }else{
            if(isset($_FILES['img'])){
                $img_name=$_FILES['img']['name'];
                $img_type=$_FILES['img']['type'];
                $tmp_name=$_FILES['img']['tmp_name'];

                $img_expload = explode('.',$img_name);
                $img_ext=end($img_expload);

                $extensions=['png', 'jpg', 'jpeg'];

                if(in_array($img_ext,$extensions)===true){
                    $time=time();
                    $new_image_name=$time.$img_name;
                    if(move_uploaded_file($tmp_name,"images/".$new_image_name)){
                        $status="Active now";
                        $random_id=rand(time(),100000);
                        $sql1=mysqli_query($conn,"INSERT INTO users(unique_id,fname,lname,email,password,img,status) values ('$random_id','$fname','$lname','$email','$password','$new_image_name','$status')");
                        if($sql1){
                            $sql2=mysqli_query($conn,"SELECT * FROM users WHERE email = '$email'");
                            if(mysqli_num_rows($sql2)>0){
                                $row =mysqli_fetch_assoc($sql2);
                                $_SESSION['unique_id']=$row['unique_id'];
                                echo 'Successfully sign up';
                            }
                        }else{
                            echo 'Oopppsss, Something went wrong!';
                        }
                    }
                }else{
                    echo 'Invalid image format';
                }
            }else{
                echo "Please select an image file";
            }
        }
    }else{
        echo "$email this is not a valid email address";
    }
}else{
    echo "All input fields are required";
}
?>