   </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php foreach ($archivos_apoyo as $archivo): ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="border rounded p-3">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-file-pdf me-2 text-danger fs-4"></i>
                                                <div>
                                                    <strong><?php echo htmlspecialchars($archivo['nombre_original']); ?></strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        Subido: <?php echo date('d/m/Y H:i', strtotime($archivo['fecha_subida'])); ?>
                                                        | Tamaño: <?php echo round($archivo['tamano_archivo'] / 1024, 2); ?> KB
                                                    </small>
                                                    <?php if (!empty($archivo['descripcion'])): ?>
                                                        <br><small><?php echo htmlspecialchars($archivo['descripcion']); ?></small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="mt-2">
                                                <a href="/<?php echo htmlspecialchars($archivo['ruta_archivo']); ?>" 
                                                   target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye me-1"></i>Ver
                                                </a>
                                                <a href="/<?php echo htmlspecialchars($archivo['ruta_archivo']); ?>" 
                                                   download class="btn btn-sm btn-outline-success">
                                                    <i class="fas fa-download me-1"></i>Descargar
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Preguntas -->
                <?php if (!empty($preguntas)): ?>
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-question-circle me-2"></i>
                                Preguntas (<?php echo count($preguntas); ?> preguntas)
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($preguntas as $index => $pregunta): ?>
                                <div class="mb-4 p-3 border rounded">
                                    <h6><strong>Pregunta <?php echo $index + 1; ?> (<?php echo $pregunta['puntos']; ?> puntos):</strong></h6>
                                    <p><?php echo htmlspecialchars($pregunta['pregunta']); ?></p>
                                    
                                    <p><strong>Tipo:</strong> 
                                        <span class="badge bg-secondary">
                                            <?php 
                                            switch($pregunta['tipo_pregunta']) {
                                                case 'opcion_multiple': echo 'Opción Múltiple'; break;
                                                case 'verdadero_falso': echo 'Verdadero/Falso'; break;
                                                case 'respuesta_libre': echo 'Respuesta Libre'; break;
                                            }
                                            ?>
                                        </span>
                                    </p>
                                    
                                    <?php if ($pregunta['tipo_pregunta'] == 'opcion_multiple'): ?>
                                        <?php $opciones = json_decode($pregunta['opciones'], true); ?>
                                        <p><strong>Opciones:</strong></p>
                                        <ul>
                                            <?php foreach ($opciones as $opcion): ?>
                                                <li><?php echo htmlspecialchars($opcion); ?>
                                                    <?php if ($opcion === $pregunta['respuesta_correcta']): ?>
                                                        <span class="badge bg-success ms-2">CORRECTA</span>
                                                    <?php endif; ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php elseif ($pregunta['tipo_pregunta'] == 'verdadero_falso'): ?>
                                        <p><strong>Respuesta Correcta:</strong> 
                                            <span class="badge bg-success"><?php echo $pregunta['respuesta_correcta']; ?></span>
                                        </p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Entregas de Estudiantes -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-users me-2"></i>
                            Entregas de Estudiantes (<?php echo count($entregas); ?>)
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($entregas)): ?>
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-inbox fs-1 mb-3"></i>
                                <p>Aún no hay entregas de estudiantes</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Estudiante</th>
                                            <th>Fecha Entrega</th>
                                            <th>Respuestas</th>
                                            <th>Archivos</th>
                                            <th>Puntos</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($entregas as $entrega): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($entrega['nombres'] . ' ' . $entrega['apellidos']); ?></strong>
                                                    <br><small class="text-muted">DNI: <?php echo $entrega['dni']; ?></small>
                                                </td>
                                                <td><?php echo date('d/m/Y H:i', strtotime($entrega['fecha_entrega'])); ?></td>
                                                <td><?php echo $entrega['respuestas_enviadas']; ?></td>
                                                <td><?php echo $entrega['archivos_enviados']; ?></td>
                                                <td>
                                                    <?php echo $entrega['puntos_obtenidos'] ?? 0; ?> / <?php echo $tarea['puntaje_maximo']; ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo $entrega['estado_entrega'] == 'ENTREGADO' ? 'success' : 'warning'; ?>">
                                                        <?php echo $entrega['estado_entrega']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="grade_task.php?entrega_id=<?php echo $entrega['entrega_id']; ?>" 
                                                       class="btn btn-sm btn-primary">
                                                        <i class="fas fa-eye"></i> Ver
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>