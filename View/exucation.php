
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
               <b>Qualification Detals</b>
               <div class="col-md-12 m-auto bg-info py-2">
                  <div class="row">
                     <div class="col-md-6 text-left">
                    <h6>&nbsp;&nbsp;&nbsp;Your Exucation Summary</h6>
                 </div>
                 <div class="col-md-6 text-end">
                    <a href="" class="btn btn-success"><i class="fa fa-plus" style="font-size:20px;"></i>&nbsp;Qualification</a>&nbsp;&nbsp;&nbsp;
                 </div>
                  </div>
               </div>
               <table class="table table-bordered">
                 <thead>
                    <tr>
                        <th>No</th>
                        <th>Cose Name</th>
                        <th>Bord/Univercity</th>
                        <th>Pas/Sgp</th>
                        <th>Yeary</th>
                    </tr>
                 </thead>
                 <tbody></tbody>
               </table>
           </div>
        </div>
        <?php include 'footer.php'; ?>
    </div>
</body>
</html>