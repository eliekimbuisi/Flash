
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Flash</title>
 <meta content="Solution complète pour une gestion d'un business efficace et sans erreur" name="description">
  <meta content="flash, vente, application, logiciel, informatique, technologie,erp" name="keywords">

  <!-- Favicons -->
  <link rel="shortcut icon" type="image/x-icon" href="b.png">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <link href="plugins/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="hold-transition login-page">



<script type="text/javascript">
let db;
let request = indexedDB.open("MaBase", 1);
request.onupgradeneeded = function(e) {
  db = e.target.result;
  db.createObjectStore("infos", { keyPath: "id" });
};
request.onsuccess = function(e) {
  db = e.target.result;
  verifierInfos();
};



function verifierInfos() {
  let tx = db.transaction("infos", "readonly");
  let store = tx.objectStore("infos");
  let getRequest = store.get("utilisateur");
  getRequest.onsuccess = function() {
    if (!getRequest.result) {
 window.location.href='/login';     
    }else{
const data = getRequest.result;
window.location.href='/remember';  
    }
  };
}

 window.onload = function() {
  verifierInfos();
};

  
</script>

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>
