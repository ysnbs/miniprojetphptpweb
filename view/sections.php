<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>liste des etudiants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style> 
        body{
            padding: 20px;
        }
        td,th{
            text-align:center; 
            vertical-align: middle;
        }
    </style>
</head>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<body>
<nav class="navbar navbar-expand-lg bg-primary " style="margin-bottom:10px ;">
  <div class="container-fluid">
    <div class="navbar-brand" style="user-select: none;" >Students Management System</div>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse "  id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-link active" aria-current="page" href="/index.php">Home</a>
        <a class="nav-link" href="/etudiants.php">Liste des etudiants</a>
        <a class="nav-link" href="/sections.php">Liste des sections</a>
        <a class="nav-link" href="/logout.php">Logout</a>
      </div>
    </div>
  </div>
</nav>
<div class=""   >
     Liste des Sections
</div>
<div class="container">
    <table id="sectionsTable"  class="table table-striped">
    <thead>
        <tr>
            <th style=" text-align:center; 
            vertical-align: middle;">ID</th>
            <th  style="text-align:center; 
            vertical-align: middle;">Designation</th>
            <th style=" text-align:center; 
            vertical-align: middle;">Description</th>
            <th style=" text-align:center; 
            vertical-align: middle;">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($sections as $s):?>
          <tr>  
            <th><?= $s["id"] ?> </th>
            <th><?= $s["designation"] ?></th>
            <th><?= $s["description"] ?></th>
            <th>
                <a href="/etudiants.php?section=<?= $s["id"] ?>">
                    <i class="bi bi-list-ol"></i>
                 </a>
            </th>
          </tr>
        <?php endforeach; ?>
    </tbody>
    </table>
</div>
</body>
<script>
$(document).ready(function() {
    $('#sectionsTable').DataTable({
        pageLength: 5,
        dom: 'Bfrtip',
        buttons: [
            'copy',   
            'csv',     
            'excel',
            'pdf'
        ],
    });
});
</script>
</html>