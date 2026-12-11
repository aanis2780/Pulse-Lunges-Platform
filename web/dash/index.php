<?php
require_once __DIR__ . '/traitement/function.php'; require_role('id', '../login_admin.php');

include("dashboard.php");
require_once("traitement/function.php");

 ?>
 <!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>Demande</title>

  <!-- Custom fonts for this template-->
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="css/sb-admin-2.min.css" rel="stylesheet">

<link rel="stylesheet" href="../static/css/theme.css">
</head>

<body id="page-top">

        <!--page content-->
        <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-2 text-gray-800">Demande étudiants</h1>
          <p class="mb-4">Accepter / refuser les demandes des nouvelles étudiants !</p>

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Demandes</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>Id</th>
                      <th>Nom</th>
                      <th>Date de naissance</th>
                      <th>Email</th>
                      <th>Mot de passe</th>
                      <th>Accepter</th>
                      <th>Refuser</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $sql = "SELECT * FROM `demande_student`";
                    $result = PDO($sql, array());

                    while ($row = $result->fetch()) {
                        echo "<tr>";
                        echo "<td>" . e($row['id']) . "</td>";
                        echo "<td>" . e($row['name']) . "</td>";
                        echo "<td>" . e($row['date_of_birth']) . "</td>";
                        echo "<td>" . e($row['email']) . "</td>";
                        echo "<td>" . e($row['password']) . "</td>";
                        echo '<td><form method="POST" action="accepter_student.php" onsubmit="return confirm(\'Êtes-vous sûr de vouloir accepter cet étudiant ?\')">' . csrf_field() . '<input type="hidden" name="id" value="' . e($row['id']) . '"><button class="btn btn-success">Accepter</button></form></td>';
                        echo '<td><form method="POST" action="refuser_student.php" onsubmit="return confirm(\'Êtes-vous sûr de vouloir refuser cet étudiant ?\')">' . csrf_field() . '<input type="hidden" name="id" value="' . e($row['id']) . '"><button class="btn btn-danger">Refuser</button></form></td>';
                        echo "</tr>";
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
        <!-- /.container-fluid -->

      </div>
      <!-- End of Main Content -->

      <!-- Footer -->
      <footer class="sticky-footer bg-white">
        <div class="container my-auto">
          <div class="copyright text-center my-auto">
            <span>Copyright &copy; Pulse Lungs Apprentissage-<?php echo Date('Y'); ?></span>
          </div>
        </div>
      </footer>
      <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

  </div>
  <!-- End of Page Wrapper -->

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Bootstrap core JavaScript-->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="js/sb-admin-2.min.js"></script>

  <!-- Page level plugins -->
  <script src="vendor/chart.js/Chart.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="js/demo/chart-area-demo.js"></script>
  <script src="js/demo/chart-pie-demo.js"></script>

</body>

</html>
