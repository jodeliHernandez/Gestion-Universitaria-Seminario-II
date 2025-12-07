<?php

if ($_SESSION["rol"] != "Administrador") {

	echo '<script>

	window.location = "http://localhost/universidad/inicio";
	</script>';

	return;
}

?>


<div class="content-wrapper">

	<section class="content-header">

		<?php

		$exp = explode("/", $_GET["url"]);

		// Inicializamos el ID
		$valorC = 0;

		// Buscamos un valor numérico válido en la posición esperada
		if (isset($exp[1]) && is_numeric($exp[1]) && count($exp) == 2) {
			// URL tipo /Estudiantes/1
			$valorC = (int)$exp[1];
		} elseif (isset($exp[2]) && is_numeric($exp[2]) && count($exp) >= 3) {
			// URL tipo /Estudiantes/Ver-Plan/1/key12
			$valorC = (int)$exp[2];
		}

		$carrera = CarrerasC::CarreraC("id", $valorC);

		if ($carrera && isset($carrera["nombre"])) {
			echo '<h1>Estudiantes de: ' . htmlspecialchars($carrera["nombre"]) . '</h1>';
		} else {
			echo '<h1>Carrera no encontrada</h1>';
		}



		?>


	</section>

	<section class="content">

		<div class="box">

			<div class="box-body">

				<table class="table table-bordered table-hover table-striped">

					<thead>
						<tr>
							<th>Libreta</th>
							<th>Apellido y Nombre</th>
							<th></th>
						</tr>
					</thead>

					<tbody>

						<?php

						$columna = null;
						$valor = null;

						$resultado = UsuariosC::VerUsuariosC($columna, $valor);

						foreach ($resultado as $key => $value) {

							if ($value["id_carrera"] == $exp[1]) {

								echo '<tr>
									<td>' . $value["libreta"] . '</td>
									<td>' . $value["apellido"] . ' ' . $value["nombre"] . '</td>

									<td>
										<a href="Ver-Plan/' . $value["id_carrera"] . '/' . $value["libreta"] . '">
											<button class="btn btn-primary">Plan de Estudios</button>
										</a>
									</td>
								</tr>';
							}
						}

						?>

					</tbody>

				</table>

			</div>

		</div>

	</section>

</div>