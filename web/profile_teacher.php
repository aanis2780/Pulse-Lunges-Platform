<?php
require_once __DIR__ . '/traitement/function.php'; require_role('teacher_id', 'login_teacher.php');

if (session_status() === PHP_SESSION_NONE) { session_start(); }

?>

<!DOCTYPE html>

<html lang="en">

  <head>

    <!-- Required meta tags -->

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->

    <link rel="stylesheet" href="static/css/bootstrap.css">

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.2/css/all.css" integrity="sha384-oS3vJWv+0UjzBfQzYUhtDYW+Pj2yciDJxpsK1OYPAYjqT085Qq/1cq5FLXAZQ7Ay" crossorigin="anonymous">

    <link rel="stylesheet" href="static/css/profile.css">

    <link rel="stylesheet" href="static/css/index.css">

    <title>Profile</title>

<link rel="stylesheet" href="static/css/theme.css">
</head>

<body>

    <!-- Nav BAR -->

   <?php

   include("traitement/navbar_teacher.php");

   require_once("traitement/function.php");



   

 








   



    ?>

    <!-- End NAV BAR -->

    

    <?php

if(isset($_SESSION['teacher_id'])){
  $id = $_SESSION['teacher_id'];
  
  $sql = "SELECT * FROM `teacher` WHERE teacher_id=? ";
  $value = array($id);
  
  $result = PDO($sql,$value);
  
      if($result->rowCount()!=0)  {
              while($row = $result->fetch())
                  {
                    
                    $name = $row['name'] ;
                    $date_of_birth = $row['date_of_birth'] ;
                    $email= $row['email'] ;
                    
                  }
  
              
      }
    }  



    ?>

    <br>

    <div class="container">

        <div class="row">

          <div class="col-lg-4 col-md-4 col-sm-12">

            <div class="card text-center">

                <div class="card-header">

                  Bonjour

                </div>

                <div class="card-body">

                   <div class="textcenter">

                   <!-- la photo de profile-->

                    <?php 

                        echo '<img src="./defaultpicture.png">';


                   ?>

                      <br>

                     

                    </div>

                    <br>

                   

                  <p class="card-text"><b><?php echo e($name) ; ?></b></p>

                  <p class="card-text"><b><?php  echo e($email)."";?></b></p>

                </div>

                <div class="card-footer text-muted">

                  <?php  

                    

                      echo '<a href="chose_lvl_quiz.php" class="btn btn-info">Ajouter Quiz</a>';
                      echo '<a href="addcour.php" class="btn btn-info">Ajouter Cour</a>';
                      echo '<a href="quiz_espace_teacher.php" class="btn btn-info">Quiz disponible </a><br>';

                  ?>



                  <a href="traitement/deconnexion_teacher.php" class="btn btn-danger">Déconnexion</a>

                </div>

              </div>

          </div>

          <div class="col-lg-8 col-md-8 col-sm-12">

            <div class="card text-center">

                <div class="card-header">

                  Information

                </div>

                <div class="card-body">

                    <p class="text"><b>Code : </b><?php  echo $_SESSION['teacher_id'];?></p>

                    <p class="text"><b>Nom : </b><?php  echo e($name);?></p>

                    <p class="text"><b>Date Naissance : </b><?php  echo e($date_of_birth);?></p>

                    <p class="text"><b>Adresse : </b><?php  echo e($email);?></p>

                </div>

                <div class="card-footer text-muted">

                    <div class="textright">

                    <button type="button" class="btn btn-outline-success btn-sm " data-toggle="modal" data-target="#exampleModal" data-whatever="@getbootstrap">Modifier</button>

                    </div> 

                    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

                     <div class="modal-dialog" role="document">

                        <div class="modal-content">

                        <div class="modal-header">

                            <h5 class="modal-title" id="exampleModalLabel">Modification</h5>

                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                            <span aria-hidden="true">&times;</span>

                            </button>

                        </div>

                        <div class="modal-body">



                           

                        <form action="traitement/modifier_teacher.php" method="POST">         

                            
                            

                              <?php 
                              
                              echo '<input type="hidden" name="id" value="'.e($_SESSION['teacher_id']).'"> ';?>

                            

                            <div class="form-group">

                                <label for="recipient-name" class="col-form-label">Nouveau mot de pass</label>
                                <input type="password" class="form-control" id="recipient-name" name="pass1">
                                <p class="sup2"style="color: red; font-size: 80%;text-align: left;"><i class="fas fa-exclamation-triangle"></i> Si vous voulez changer le mot de passe remplir ce champs</p>

                                

                            </div>

                            

                            <div class="form-group">

                                <label for="recipient-name" class="col-form-label">Nom</label>

                                <input type="text" class="form-control" id="recipient-name" name="name" 

                                value="<?php echo e($name); ?>">

                            </div>

                            <div class="form-group">

                                <label for="recipient-name" class="col-form-label">date Naissance</label>

                                <input type="date" class="form-control" id="recipient-name" name="date_of_birth"

                                value="<?php echo e($date_of_birth); ?>">

                            </div>

                            <div class="form-group">

                                <label for="recipient-name" class="col-form-label">Email</label>

                                <input type="text" class="form-control" id="recipient-name" name="email"

                                value="<?php echo e($email); ?>">

                            </div>

                            <div class="modal-footer">

                            <input type="submit" class="btn btn-primary btn-sm" value="Enregistrer">

                             </div>
                             

                           </form>

                        </div>

                        

                        </div>

                    </div>

                    </div>

                </div>

              </div>

          </div>

        </div>

      </div>

        



<?php

include("traitement/footer.php");

?>  

<!-- End Footer -->

    <!-- End Posts Section -->

    <!-- Optional JavaScript -->

    <!-- jQuery first, then Popper.js, then Bootstrap JS -->

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" integrity="sha384-b/U6ypiBEHpOf/4+1nzFpr53nxSS+GLCkfwBdFNTxtclqqenISfwAzpKaMNFNmj4" crossorigin="anonymous"></script>

    <script src="static/js/bootstrap.js"></script>

</body>

</html>