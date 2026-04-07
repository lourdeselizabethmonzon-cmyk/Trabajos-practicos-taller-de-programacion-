<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sobre mí</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
   </head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">Mi Sitio</a>
      <div class="navbar-nav">
           <a class="nav-link" href="/">Inicio</a>
           <a class="nav-link active" href="/sobre-mi">Sobre mí</a>
       </div>
    </div>
</nav>
   <div class="card mt-4">
   <div class="card-body">
    <h2>Formulario de contacto</h2>
 <form>
  <div class="mb-3">
     <label class="form-label">Nombre</label>
     <input type="text" class="form-control" placeholder="Ingrese su
nombre">
 </div>
     <div class="mb-3">
     <label class="form-label">Email</label>
    <input type="email" class="form-control" placeholder="Ingrese su
email">
     </div>
     <div class="mb-3">
     <label class="form-label">Mensaje</label>
     <textarea class="form-control" rows="3"></textarea>
 </div>
 <button type="submit" class="btn btn-success">
 Enviar mensaje
 </button>
 </form>
 </div>
</div>

</body>
</html>