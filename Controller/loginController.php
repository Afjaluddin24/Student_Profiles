<?php
include "../Dbconnection.php";

echo "<script>
        setTimeout(function(){
            var Mes = document.getElementById('Message');
            Mes.style='display:none';
        },3000) 
       </script>";
class loginController{
  private $conn;

  function __construct()
  {
    $this->conn = new Dbconnection();
    $this->conn = $this->conn->conn;
  }

  function postLogin($Username,$Password)
  {
    try{
       $Query = "SELECT * FROM `studentmat` WHERE Name=:name and Pass=:pass";
       $stmt = $this->conn->prepare($Query);
       $stmt->bindParam(":name",$Username);
       $stmt->bindParam(":pass",$Password);
       $stmt->execute();
       if($stmt->rowCount() > 0)
       {
          while($row = $stmt->fetch())
          {
            
             $Name = $row["Name"];
             $Id = $row["Sid"];
             setcookie("Username",$Name,time() + 3600 * 2 , "/");
             setcookie("UserId",$Id,time() + 3600 * 2 , "/");
             echo "<div class='alert alert-success' id='Message'>Login Successdully</div>";
             echo "<script>
                  setTimeout(function(){
                      window.location='../View/exucation.php';
                  },2000)
                </script>";
          }
         
       }
       else{
          echo "<div class='alert alert-danger' id='Message'>user name and password rong</div>";
       }
    }
    catch(Exception $e){
        echo "Error".$e;
    }
  }
 
  function getDetals($UserId)
  {
     try{
         $Query = "SELECT * FROM `studentmat` WHERE Sid=:id";
         $stmt = $this->conn->prepare($Query);
         $stmt->bindParam(":id",$UserId);
         $stmt->execute(); 
         return $stmt;  
     }catch(Exception $e){
        echo "Error".$e;
    }
  }

  function putData($Name,$Fullname,$Phone,$Email,$Address,$City,$Pincode,$Photo,$Cose,$Sid)
  {
    try{
       $Query = "UPDATE `studentmat` SET `Name`=:Name,`Fullname`=:Fullname,`Phone`=:Phone,`Email`=:Email,`Address`=:Address,`City`=:City,`Pincode`=:Pincode,`Photo`=:Photo,`Cose`=:Cose WHERE `Sid`=:Sid";
       $stmt = $this->conn->prepare($Query);
       $stmt->bindParam(":Name",$Name);
       $stmt->bindParam(":Fullname",$Fullname);
       $stmt->bindParam(":Phone",$Phone);
       $stmt->bindParam(":Email",$Email);
       $stmt->bindParam(":Address",$Address);
       $stmt->bindParam(":City",$City);
       $stmt->bindParam(":Pincode",$Pincode);
       $stmt->bindParam(":Photo",$Photo);
       $stmt->bindParam(":Cose",$Cose);
       $stmt->bindParam(":Sid",$Sid);
       if( $stmt->execute())
       {
         echo "<div class='alert alert-success' id='Message'>Update Successfully</div>";
         echo "<script>
                  setTimeout(function(){
                      window.location='../View/Profile.php';
                  },2000)
                </script>";
       }
       else{
         echo "<div class='alert alert-denger' id='Message'>Error is </div>";
       }

    }catch(Exception $ex)
    {
        echo "error".$ex;
    }
  }
}
?>