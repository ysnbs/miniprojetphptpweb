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
<div class="container">
    <?php if(($_SESSION["role"])==="admin") : ?>
    <div style="display:flex; margin-bottom:50px;">
        <input type="text" id="filtrerInput" placeholder="veuillez renseigner votre">
        <button id="filtrerBtn" style="background-color: red;" >Filtrer
        <button class="btn btn-link p-0" onclick="makeaddvisible()" id="addbutton"><i class="bi bi-person-fill-add" style ="font-size: 22px; margin-left:10px;"></i></button>
    </div>
    <?php endif; ?>
    <table id="studentsTable" class="table table-striped">
        <thead>
            <tr>
                <th style=" text-align:center; 
            vertical-align: middle;">ID</th>
                <th style=" text-align:center; 
            vertical-align: middle;">Image</th>
                <th style=" text-align:center; 
            vertical-align: middle;">Nom</th>
                <th style=" text-align:center; 
            vertical-align: middle;">Birthday</th>
                <th style=" text-align:center; 
            vertical-align: middle;">Section</th>
                <th style=" text-align:center; 
            vertical-align: middle;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($etudiants as $etudiant): ?>
                <tr>
                    <td ><?= $etudiant["id"] ?></td>
                    <td><img src="/images/<?= $etudiant["image"] ?>" class="p-0"style ="height:45px; width:45px;border-radius:50%;"> </td>
                    <td><?= $etudiant["nom"] ?></td>
                    <td><?= $etudiant["date_naissance"] ?></td>
                    <td><?= $etudiant["section_id"] ?></td>
                    <td>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <i class="bi bi-info-circle-fill text-primary" style="font-size: 30px;"></i>
                            <?php if(($_SESSION["role"])=== "admin") : ?>
                            <form action="/etudiants.php" method="post" style="margin:0;">
                                <input type="hidden" name="id" value="<?= $etudiant["id"] ?>"/>
                                <button class="btn btn-link p-0" type="submit" name="delete">
                                <i class="bi bi-eraser-fill text-primary" style="font-size: 30px;"></i>
                                </button>
                            </form>
                            <form action="/etudiants.php" method="post" style="margin:0;">
                                <input type="hidden" name="id" value="<?= $etudiant["id"] ?>"/>
                                <input type="hidden" name="nom" value="<?= $etudiant["nom"] ?>"/>
                                <input type="hidden" name="date_naissance" value="<?= $etudiant["date_naissance"] ?>"/>
                                <input type="hidden" name="section_id" value="<?= $etudiant["section_id"] ?>"/>
                                <button class="btn btn-link p-0" type="submit" name="edit">
                                    <i class="bi bi-pencil-square text-primary" style="font-size: 30px;"></i>
                                </button>
                            </form>
                            <?php endif ; ?>
                        </div>  
                    </td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php if( ($_SESSION["role"]=== "admin") && !empty($edit)): ?>
    <div style="font-size: 24px; padding:10px;">Mettre a jour un etudiant </div>   
    <form action ="/etudiants.php" method ="post">
        <div class="mb-3">
           <input type ="hidden" name="id" value="<?= $id ?>">
        <div>    
        <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">name</label>
          <input type="text" class="form-control" id="exampleInputEmail1" name="nom" value="<?= $nom ?>">
        </div>
        <div class="mb-3">
          <label for="exampleInputPassword1" class="form-label">Date de naissance</label>
          <input type="date" class="form-control" id="exampleInputPassword1" name="date_naissance" value="<?= $date_naissance?>">
        </div>
        <div class='mb-3'>
          <label for="sectionselect" class="form-label">Section</label>
          <select class="form-select" aria-label="Default select example" id="sectionselect" name="section_id">
              <?php foreach($sections as $s): ?>
                  <option value="<?= $s["id"] ?>" <?= $section_id==$s["id"] ? "selected" : ""?>> <?=$s["designation"]?> </option>
                  <?php endforeach; ?>
          </select>
          </div>
        <button type="submit" class="btn btn-primary" name="edited">Submit</button>
</form>
<?php endif; ?>

<?php if( ($_SESSION["role"]=== "admin") ): ?>
    <form action ="/etudiants.php" method ="post" id="formadd" enctype="multipart/form-data" style="display:none;"> 
        <div style="font-size: 24px; padding:10px;">Ajouter un etudiant </div>
        <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">name</label>
          <input type="text" class="form-control" id="exampleInputEmail1" name="nom">
        </div>
        <div class="mb-3">
          <label for="exampleInputPassword1" class="form-label">Date de naissance</label>
          <input type="date" class="form-control" id="exampleInputPassword1" name="date_naissance">
        </div>
           <div class="mb-3">
          <label for="exampleInputEmail1" class="form-label">image</label>
          <input type="file" class="form-control" id="exampleInputEmail1" name="image">
        </div>
        <div class='mb-3'>
          <label for="sectionselect" class="form-label">Section</label>
          <select class="form-select" aria-label="Default select example" id="sectionselect" name="section_id">
              <?php foreach($sections as $s): ?>
                  <option value="<?= $s["id"] ?>"> <?=$s["designation"]?> </option>
                  <?php endforeach; ?>
          </select>
          </div>
        <button type="submit" class="btn btn-primary" name="add">Submit</button>
</form>
<?php endif; ?>
</body>
<script>
$(document).ready(function() {
    $('#studentsTable').DataTable({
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
$('#filtrerBtn').on('click', function() {
    let value = $('#filtrerInput').val();
    table.search(value).draw(); // filtre global
});
function makeaddvisible(){
    console.log("yy")
    const form=document.getElementById("formadd");
    form.style.display="block";
}
</script>
</html>