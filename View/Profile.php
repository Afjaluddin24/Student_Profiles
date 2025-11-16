<?php
   include '../Controller/loginController.php';
   $obj = new loginController();

   $Id = $_COOKIE["UserId"];
   $stmt = $obj->getDetals($Id);
   $row = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link rel="stylesheet" href="./Link/bootstrap.min.css">
    <script src="bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="./Link/all.min.css">
    <link rel="stylesheet" href="./Link/mycss.css">
</head>
<body>
    <div>
        <?php include 'header.php'; ?>
        <div class="manu">
           <div class="col-md-11 m-auto text py-3">
               <div class="col-md-12 m-auto bg-info py-2">
                  <div class="row">
                     <div class="col-md-6 text-left">
                    <h6>&nbsp;&nbsp;&nbsp;Profile Details</h6>
                 </div>
                  </div>
               </div>
               <table class="table table-bordered">
                    <tr>
                        <th style="width: 50%;"><img src="Photo/<?php echo $row["Photo"];?>" alt="not upload" width="100%" height="100%"></th>
                        <th style="width: 50%;">
                            <div class="col-md-12 mt-3">
                                <div class="col-md-12 text-center bg-warning text-white mb-3">
                                    <b>Profile Details</b>
                                </div>
                                <form class="row" method="post" enctype="multipart/form-data">
                                     <div class="col-md-6 mb-3">
                                        <input type="text" value="<?php echo $row['Cose']; ?>" name="course" id="course" class="form-control" placeholder="Course">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <input type="text" name="fullname" value="<?php echo $row['Fullname']; ?>" id="fullname" class="form-control" placeholder="Full Name">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <input type="file" name="profilimg" value="<?php echo $row['Photo']; ?>" id="profilimg" class="form-control" placeholder="Profile Image">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <input type="text" name="username" value="<?php echo $row['Name']; ?>" id="username" class="form-control" placeholder="User name">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <input type="email" name="email" value="<?php echo $row['Email']; ?>" id="email" class="form-control" placeholder="Email">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <input type="number" value="<?php echo $row['Phone']; ?>" name="phone" id="phone" class="form-control" placeholder="Phone">
                                    </div>
                                    <div class="col-md-12 mb-3">
                                        <textarea name="address" id="address" class="form-control" placeholder="Enter Address....."><?php echo $row['Address']; ?></textarea>
                                    </div>
                                   <div class="col-md-6 mb-3">
                                        <select name="City" id="City" class="form-select">
                                            <option value="">---Select City---</option>
                                            <option value="<?php echo $row['City']; ?>" selected><?php echo $row['City']; ?></option>
                                            <option>Ahmedabad</option>
                                            <option>Surat</option>
                                            <option>Vadodara</option>
                                            <option>Rajkot</option>
                                            <option>Gandhinagar</option>
                                            <option>Bharuch</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <input type="number" value="<?php echo $row['Pincode']; ?>" name="pincode" id="pincode" class="form-control" placeholder="Pincode">
                                    </div>
                                    <div class="col-md-12 mt-2">
                                        <button id="Update" name="Update" class="btn btn-warning">Update Profile</button>
                                    </div>
                                </form>
                                <?php 
                                extract($_REQUEST);
                                  if(isset($Update))
                                  {
                                      $img = $_FILES["profilimg"]["name"];
                                      $pathe = "Photo/".$_FILES["profilimg"]["name"];
                                      $Size = 1024 * 10;

                                      if($_FILES["profilimg"]["type"] == "image/jpg" || $_FILES["profilimg"]["type"] == "image/jpeg")
                                      {
                                          if($Size > $_FILES["profilimg"]["size"])
                                          {
                                              echo "<div class='alert alert-danger' id='Message'>img upload size is 10 MB</div>";
                                          }
                                          else{
                                                echo "<div class='alert alert-success' id='Message'>Img Uploaded Successfully</div>";
                                                move_uploaded_file($_FILES["profilimg"]["tmp_name"],$pathe);
                                                $obj->putData($username,$fullname,$phone,$email,$address,$City,$pincode,$img ,$course,$Id);
                                          }
                                      }
                                      else{
                                            echo "<div class='alert alert-danger' id='Message'>Img Not Uploaded Please Select JPG or JPEG Image</div>";
                                      }
                                  }
                                ?>
                            </div>
                        </th>
                    </tr>
               </table>
           </div>
        </div>
        <?php include'footer.php';?>
    </div>
</body>
<script>
    setTimeout(function(){
        var Mes = document.getElementById('Message')
        if(Mes){
            Mes.style.display = 'none';
        }   
     }, 3000);
</script>
</html>