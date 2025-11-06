<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto AWCS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" 
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
    </head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow">
    <div class="container-fluid container">
        <a class="navbar-brand" href="#">
            <i class="bi bi-shield-fill-check me-2"></i> 
            Noticias
        </a>
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-list-nested me-1"></i> Explorar Secciones
                </a>
                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="#">Política</a></li>
                    <li><a class="dropdown-item" href="#">Salud</a></li>
                    <li><a class="dropdown-item" href="#">Tecnología</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#">Todas las Noticias</a></li>
                </ul>
            </li>
        </ul>

        <form class="d-flex mx-3" role="search">
            <input class="form-control me-2" type="search" placeholder="Buscar noticia o tema..." aria-label="Search">
        </form>

        <div class="d-flex">
            <button class="btn btn-outline-light me-2" type="button" data-bs-toggle="modal" data-bs-target="#publicarModal">
                <i class="bi bi-plus-lg"></i> Publicar
            </button>
            <button class="btn btn-secondary" type="button">
                <i class="bi bi-person-circle"></i> Login
            </button>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row">

        <div class="col-lg-8">
            <h5 class="mb-3">Nuevas Noticias y en Debate</h5>

            <div class="card mb-3 shadow-sm border-0">
                <div class="row g-0 align-items-center">

                    <div class="col-1 text-center py-2 votation-column d-flex flex-column align-items-center">
                       <button class="upvote-btn">
                        &#9650;
                       </button>
                       <strong class="h5">42</strong> 
                       <button class="downvote-btn">
                        &#9660;
                       </button>
                    </div>
                    <div class="col-11">
                        <div class="card-body py-2">
                            
                            <span class="badge bg-warning me-2 text-dark"><i class="bi bi-clock-fill me-1"></i> PENDIENTE DE VERIFICACIÓN</span>
                            <span class="badge bg-secondary me-2">POLÍTICA</span>
                            
                            <a href="#" class="card-title h5 d-block post-card-link mt-1 text-decoration-none">
                                El ttulo de la noticia que está siendo evaluada por la comunidad
                            </a>
                            <small class="text-muted d-block mb-1">
                                Subido por: (Usuario) Fuente: ejemplo.com Hace 3 horas
                            </small>

                            <a href="#" class="text-secondary text-decoration-none mt-2 d-inline-block">
                                <i class="bi bi-chat-fill"></i> 12 Comentarios
                            </a>
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-3 shadow-sm border-0">
                <div class="row g-0 align-items-center">
                    <div class="col-1 text-center py-2 votation-column d-flex flex-column align-items-center">
                       <button class="upvote-btn">
                        &#9650;
                       </button>
                       <strong class="h5">256</strong> 
                       <button class="downvote-btn">
                        &#9660;
                       </button>
                    </div>
                    <div class="col-11">
                        <div class="card-body py-2">
                            <span class="badge bg-success me-2"><i class="bi bi-check-circle-fill me-1"></i> VERDADERA</span>
                            <span class="badge bg-secondary me-2">SALUD</span>
                            <a href="#" class="card-title h5 d-block post-card-link mt-1 text-decoration-none">
                                Nuevo avance científico confirma la teoría...
                            </a>
                            <small class="text-muted d-block mb-1">
                                Subido por (Verificador Oficial) Fuente: scientificjournal.org Hace 1 día
                            </small>
                            <a href="#" class="text-secondary text-decoration-none mt-2 d-inline-block">
                                <i class="bi bi-chat-fill"></i> 45 Comentarios
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert alert-info text-center mt-5" role="alert">
                <i class="bi bi-info-circle-fill"></i> No hay más publicaciones disponibles por ahora.
            </div>

        </div>
        <div class="col-lg-4">
            
            <div class="card shadow-sm mb-4 border-primary border-3">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-book-fill me-2"></i> Sobre VeriNoticias
                </div>
                <div class="card-body">
                    <p class="card-text small">Nuestra misión es verificar la veracidad de las noticias. Usa los votos para indicar si la noticia te parece creíble. ¡Publica fuentes y evidencia en los comentarios!</p>
                    <a href="#" class="btn btn-sm btn-outline-primary w-100">Ver Reglas Completas</a>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <i class="bi bi-graph-up-arrow me-2"></i> Temas en Tendencia
                </div>
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item"><a href="#">#Elecciones2024</a> (15 posts)</li>
                    <li class="list-group-item"><a href="#">#VacunaCOVID</a> (8 posts)</li>
                    <li class="list-group-item"><a href="#">#InteligenciaArtificial</a> (5 posts)</li>
                </ul>
            </div>
            
        </div>
        </div>
</div>

<div class="modal fade" id="publicarModal" tabindex="-1" aria-labelledby="publicarModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="publicarModalLabel">Enviar Noticia para Verificación</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <form method="post" action="publicar.php">
            
            <div class="mb-3">
                <label for="titulo" class="form-label">Título de la Noticia:</label>
                <input type="text" class="form-control" id="titulo" name="titulo" placeholder="Pega el titular aquí" required>
            </div>
            
            <div class="mb-3">
                <label for="enlace" class="form-label">Enlace Original (URL):</label>
                <input type="url" class="form-control" id="enlace" name="enlace" placeholder="https://ejemplo.com/noticia" required>
            </div>

            <div class="mb-3">
                <label for="seccion" class="form-label">Sección/Tema:</label>
                <select class="form-select" id="seccion" name="seccion" required>
                    <option value="" selected disabled>Selecciona una sección...</option>
                    <option value="Deporte">Deporte</option>
                    <option value="Ciencia">Ciencia</option>
                    <option value="Política">Política</option>
                    <option value="Series / Películas">Series / Películas</option>
                    <option value="Animales">Animales</option>
                    <option value="Video Juegos">Video Juegos</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="comentario" class="form-label">Comentario/Resumen (Opcional):</label>
                <textarea class="form-control" id="comentario" name="comentario" rows="3" placeholder="Añade contexto o resumen..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-3">Publicar para Verificación</button>
        </form>
        </div>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>