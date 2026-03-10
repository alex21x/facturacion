
<style type="text/css">
	
	.row{
		margin-top: 5px;
	}
	h3{
		margin-bottom: 15px;
		margin-left: 10px;
		font-weight: bold;
	}

	h2{
		text-align: center;
		font-weight: bold;
	}
	.session{
		margin-top: -20px;
		text-align: left;
		font-size: 12px;
	}

	.modal-dialog-scrollable .modal-body {
		max-height: calc(100vh - 200px);
		overflow-y: auto;
	}

</style>


<?PHP
	// Función auxiliar para obtener valores seguros
	$getVal = function($arr, $key, $def = '0.00') {
		return isset($arr[$key]) && $arr[$key] ? $arr[$key] : $def;
	};
	
	// Mapeo de tipos de pago (incluye Otros)
	$tipos = ['Efectivo' => 'totalContado', 'Deposito' => 'totalDeposito', 'Cheque' => 'totalCheque', 
			  'Tarjeta' => 'totalTarjeta', 'Cupon' => 'totalCupon', 'Crédito' => 'totalCredito',
			  'Transferencia' => 'totalTransferencia', 'Yape' => 'totalYape', 'Plin' => 'totalPlin', 'Culqui' => 'totalCulqui', 'Otros' => 'totalOtros'];
	
	// Inicializar variables de ventas
	foreach ($tipos as $tipo => $var) {
		$$var = $getVal($selecReporteCaja, $tipo);
	}
	
	// Ajustar efectivo por cambios
	$totalContado -= ($selectCambio_ct ?? 0) + ($selectCambio_np ?? 0);
	
	// Movimientos de caja
	$movCajIngreso = $getVal($cajaMov, 'Ingreso');
	$movCajSalida = $getVal($cajaMov, 'Salida');
	
	// Cobros
	$tiposCobros = ['Efectivo' => 'cobroTotalContado', 'Deposito' => 'cobroTotalDeposito', 'Cheque' => 'cobroTotalCheque',
				'Tarjeta' => 'cobroTotalTarjeta', 'Cupon' => 'cobroTotalCupon', 'Plin' => 'cobroTotalPlin', 'Culqui' => 'cobroTotalCulqui', 'Otros' => 'cobroTotalOtros'];
	foreach ($tiposCobros as $tipo => $var) {
		$$var = $getVal($selecReporteCobro, $tipo);
	}
	
	// Ingresos y costos
	$ingresoTributario = $ingresoTributario ?? '0.00';
	$ingresoNoTributario = $ingresoNoTributario ?? '0.00';
	$ingresoTotalVentas = $ingresoTotal ?? '0.00';
	$costoTributario = $costoTributario ?? '0.00';
	$costoNoTributario = $costoNoTributario ?? '0.00';
	$costoTotalVentas = $costoTotal ?? '0.00';

?>

<div class="modal-dialog modal-lg modal-dialog-scrollable">
	<div class="modal-content">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
		<div class="modal-title">
		<div class="col-md-9">
				<h2>CIERRE DE CAJA</h2>
			</div>
			<div class="col-md-3">
			<div class="session">	
			<?PHP
                $nombre = (strpos($this->session->userdata('usuario'), ' ') != '')?substr($this->session->userdata('usuario'), 0,  strpos($this->session->userdata('usuario'), ' ')):$this->session->userdata('usuario');
                                    ?>
                <li><?PHP echo $nombre.' '.$this->session->userdata('apellido_paterno'); ?><?PHP echo "<br>".$this->session->userdata('almacen_nom'); ?>&nbsp;&nbsp;&nbsp;&nbsp;</li>
        	</div>      
        	</div>
        </div>	
	</div>

	<div class="modal-body">
		<form id="formCierreCaja">
			<input type="hidden" name="caja_id" id="caja_id" value="<?= $caja->id?>">			
				<div class="row">
				<div class="col-md-3">
					<label> Fecha de Apertura</label>

				</div>
				<div class="col-md-6">
					<input type="text" class="form-control" name="fecha_apertura" id="fecha_apertura" value="<?= $caja->fechaApertura?>" readonly>					
				</div>
				</div>
				<div class="row">                    
					<h3>Ventas</h3>                
					<div class="col-md-3">
						<label> Efectivo</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="totalContado" id="totalContado" value="<?= $totalContado?>" readonly>                    
					</div>
				</div>        
				<div class="row">
					<div class="col-md-3">
						<label> Deposito</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="totalDeposito" id="totalDeposito" value="<?= $totalDeposito;?>" readonly>                    
					</div>
				</div>    
				<div class="row">
					<div class="col-md-3">
						<label> Cheque</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="totalCheque" id="totalCheque" value="<?= $totalCheque?>" readonly>                    
					</div>
				</div>    
				<div class="row">
					<div class="col-md-3">
						<label> Tarjeta</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="totalTarjeta" id="totalTarjeta" value="<?= $totalTarjeta?>" readonly>                    
					</div>
				</div>                    
				<div class="row">
					<div class="col-md-3">
						<label> Cupon</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="totalCupon" id="totalCupon" value="<?= $totalCupon?>" readonly>                    
					</div>
				</div>    
				<div class="row">
					<div class="col-md-3">
						<label> Credito</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="totalCredito" id="totalCredito" value="<?= $totalCredito?>" readonly>                    
					</div>
				</div>    
				<div class="row">
					<div class="col-md-3">
						<label> Transferencia</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="totalTransferencia" id="totalTransferencia" value="<?= $totalTransferencia?>" readonly>                    
					</div>
				</div>    
				<div class="row">
					<div class="col-md-3">
						<label> Yape</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="totalYape" id="totalYape" value="<?= $totalYape?>" readonly>                    
					</div>
				</div>    
				<div class="row">
					<div class="col-md-3">
						<label> Plin</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="totalPlin" id="totalPlin" value="<?= $totalPlin ?? '0.00'?>" readonly>
					</div>
				</div>
				<div class="row">
					<div class="col-md-3">
						<label> Culqui</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="totalCulqui" id="totalCulqui" value="<?= $totalCulqui ?? '0.00'?>" readonly>
					</div>
				</div>
				<div class="row">
					<div class="col-md-3">
						<label> Otros</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="totalOtros" id="totalOtros" value="<?= $totalOtros ?? '0.00'?>" readonly>
					</div>
				</div>
				<div class="row">					
						<h3>Total de Ventas</h3>					
					<div class="col-md-3">
						<label> Ingreso Tributario (BV , FV)</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="ingresoTributario" id="ingresoTributario" value="<?= $ingresoTributario?>" readonly>					
					</div>					
				</div>
				<div class="row">					
					<div class="col-md-3">
						<label> Ingreso No Tributario (NV)</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="ingresoNoTributario" id="ingresoNoTributario" value="<?= $ingresoNoTributario?>" readonly>					
					</div>					
				</div>
				<div class="row">					
					<div class="col-md-3">
						<label> Total Ingresos</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="montoTotal" id="montoTotal" value="<?= $ingresoTotalVentas?>" readonly style="background-color: #fff3cd;">					
					</div>					
				</div>
				<div class="row">					
					<div class="col-md-3">
						<label> Costo Tributario (BV , FV)</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="costoTributario" id="costoTributario" value="<?= $costoTributario?>" readonly>					
					</div>					
				</div>
				<div class="row">					
					<div class="col-md-3">
						<label> Costo No Tributario (NV)</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="costoNoTributario" id="costoNoTributario" value="<?= $costoNoTributario?>" readonly>					
					</div>					
				</div>
				<div class="row">					
					<div class="col-md-3">
						<label> Costo Total</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="costoTotal" id="costoTotal" value="<?= $costoTotalVentas?>" readonly style="background-color: #fff3cd;">					
					</div>					
				</div>
				<div class="row">					
					<div class="col-md-3">
						<label> Margen de Ganancia</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="margenGanancia" id="margenGanancia" value="0.00" readonly style="background-color: #e8f5e9; font-weight: bold;">					
					</div>					
				</div>
				<!-- COBROS ALEXANDER FERNANDEZ 21-10-2020  ----->
				<!--<div class="row">					
					<h3>Cobros</h3>				
					<div class="col-md-3">
						<label> Efectivo</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="cobroTotalContado" id="cobroTotalContado" value="<?= $cobroTotalContado?>" readonly>					
					</div>
				</div>	
				<div class="row">
					<div class="col-md-3">
						<label> Deposito</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="cobroTotalDeposito" id="cobroTotalDeposito" value="<?= $cobroTotalDeposito;?>" readonly>					
					</div>
				</div>	
				  <div class="row">
					<div class="col-md-3">
						<label> Cheque</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="cobroTotalCheque" id="cobroTotalCheque" value="<?= $cobroTotalCheque?>" readonly>					
					</div>
				</div>	
				 <div class="row">
					<div class="col-md-3">
						<label> Tarjeta</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="cobroTotalTarjeta" id="cobroTotalTarjeta" value="<?= $cobroTotalTarjeta?>" readonly>					
					</div>
				</div>					
				<div class="row">
					<div class="col-md-3">
						<label> Cupon</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="cobroTotalCupon" id="cobroTotalCupon" value="<?= $cobroTotalCupon?>" readonly>
					</div>
				</div>	
				<div class="row">
					<div class="col-md-3">
						<label> Plin</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="cobroTotalPlin" id="cobroTotalPlin" value="<?= $cobroTotalPlin ?? '0.00'?>" readonly>
					</div>
				</div>
				<div class="row">
					<div class="col-md-3">
						<label> Culqui</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="cobroTotalCulqui" id="cobroTotalCulqui" value="<?= $cobroTotalCulqui ?? '0.00'?>" readonly>
					</div>
				</div>
				<div class="row">					
						<h3>Total</h3>					
					<div class="col-md-3">
						<label> Total Cobro</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="montoTotalCobro" id="montoTotalCobro" readonly>					
					</div>					
				</div>-->		
				<!-- COBROS ALEXANDER FERNANDEZ 21-10-2020  ----->
				<div class="row">
					<h3>Mov. de Caja</h3>
				<div class="col-md-3">
					<label> Monto Inicial</label>

				</div>
				<div class="col-md-6">
					<input type="text" class="form-control" name="montoInicial" id="montoInicial" value="<?= $caja->saldo_inicial?>" readonly>
					
				</div>

				</div>

				<div class="row">				
					<div class="col-md-3">
						<label> Ventas Efectivo</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="totalContado" id="totalContado" value="<?= $totalContado?>" readonly>					
					</div>

				</div>


				<div class="row">																			
					<div class="col-md-3">
						<label> Ingresos</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="movCajIngreso" id="movCajIngreso" value="<?= $movCajIngreso?>" readonly>					
					</div>
				</div>		

				<div class="row">					
					<div class="col-md-3">
						<label> Egresos</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="movCajSalida" id="movCajSalida" value="<?= $movCajSalida?>" readonly>					
					</div>
				</div>		
				<div class="row">					
						<h3>Total Efectivo</h3>					
					<div class="col-md-3">
						<label> Total</label>
					</div>
					<div class="col-md-6">
						<input type="text" class="form-control" name="montoTotalEfectivo" id="montoTotalEfectivo" value="<?= $caja->ingreso?>" readonly>					
					</div>					
				</div>				
				<div class="row">
					<div class="col-md-12">
						<h3>Movimientos de Caja</h3>
						<div style="max-height: 200px; overflow-y: auto;">
							<table class="table table-bordered table-sm">
								<thead>
									<tr>
										<th>Fecha</th>
										<th>Tipo</th>
										<th>Descripción</th>
										<th>Monto</th>
									</tr>
								</thead>
								<tbody>
									<?php if (!empty($movimientosCaja)) {
										foreach ($movimientosCaja as $mov) {
											echo '<tr>';
											echo '<td>' . htmlspecialchars($mov['fecha']) . '</td>';
											echo '<td>' . htmlspecialchars($mov['tipo']) . '</td>';
											echo '<td>' . htmlspecialchars($mov['descripcion']) . '</td>';
											echo '<td style="text-align:right;">S/. ' . number_format($mov['monto'], 2, '.', ',') . '</td>';
											echo '</tr>';
										}
									} else {
										echo '<tr><td colspan="4" style="text-align:center;">Sin movimientos</td></tr>';
									} ?>
								</tbody>
							</table>
						</div>
						<h3>Detalle de Ganancia por Producto</h3>
						<div style="max-height: 300px; overflow-y: auto;">
								<style>
									.detalle-ganancia-producto-table {
										font-size: 11px;
									}
									@media (max-width: 768px) {
										.detalle-ganancia-producto-table {
											font-size: 10px;
										}
									}
								</style>
								<table class="table table-striped table-hover table-sm detalle-ganancia-producto-table">
							<thead class="table-dark">
								<tr>
									<th>Producto</th>
									<th style="text-align: right;">Cantidad</th>
									<th style="text-align: right;">P.V. Unitario</th>
									<th style="text-align: right;">P.C. Unitario</th>
									<th style="text-align: right;">Total Venta</th>
									<th style="text-align: right;">Total Costo</th>
									<th style="text-align: right;">Ganancia</th>
									<th>Comprobante</th>
									<th>Tipo</th>
									<th>Tipo de Pago</th>
								</tr>
							</thead>
								<tbody>
									<?PHP 
										if (!empty($detalleProductos)) {
											foreach ($detalleProductos as $prod) {
												// Si producto_id = 0, P.C. Unitario y Total Costo deben ser 0
												$pcu = (isset($prod['producto_id']) && $prod['producto_id'] == 0) ? 0 : floatval($prod['precio_costo_unitario']);
												$costo = (isset($prod['producto_id']) && $prod['producto_id'] == 0) ? 0 : floatval($prod['totalCosto']);
												$ganancia = floatval($prod['totalVenta']) - $costo;
												echo '<tr>';
												echo '<td>' . htmlspecialchars($prod['prod_nombre']) . '</td>';
												echo '<td style="text-align: right;">' . number_format($prod['cantidad'], 2, '.', ',') . '</td>';
												echo '<td style="text-align: right;">S/. ' . number_format($prod['precio_venta_unitario'], 2, '.', ',') . '</td>';
												echo '<td style="text-align: right;">S/. ' . number_format($pcu, 2, '.', ',') . '</td>';
												echo '<td style="text-align: right;">S/. ' . number_format($prod['totalVenta'], 2, '.', ',') . '</td>';
												echo '<td style="text-align: right;">S/. ' . number_format($costo, 2, '.', ',') . '</td>';
												echo '<td style="text-align: right; font-weight: bold; color: #28a745;">S/. ' . number_format($ganancia, 2, '.', ',') . '</td>';
												echo '<td>' . htmlspecialchars($prod['comprobante']) . '</td>';
												echo '<td><span class="badge ' . ($prod['tipo'] === 'Tributario' ? 'badge-primary' : 'badge-success') . '">' . $prod['tipo'] . '</span></td>';
												// Tipo de pago
												echo '<td>' . htmlspecialchars($prod['tipo_pago'] ?? 'N/A') . '</td>';
												echo '</tr>';
											}
										} else {
											echo '<tr><td colspan="10" style="text-align: center;">No hay productos vendidos</td></tr>';
										}
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<button type="button" id="cerrarCaja" class="btn btn-danger btn-block">CERRA CAJA</button>
					</div>	
				</div>
			</form>
	</div>
	<div class="modal-footer">		
	</div>	
</div>
</div>




<script type="text/javascript">
	function calcular(){
		var montoInicial = $("#montoInicial").val();		
		var movCajIngreso = $("#movCajIngreso").val();
		var movCajSalida  = $("#movCajSalida").val();
		var totalContado  = $("#totalContado").val();
		var totalDeposito = $("#totalDeposito").val();
		var totalCheque   = $("#totalCheque").val();
		var totalTarjeta  = $("#totalTarjeta").val();
		var totalCupon    = $("#totalCupon").val();		
		var totalCredito  = $("#totalCredito").val();
		var totalTransferencia  = $("#totalTransferencia").val();
		var totalYape  = $("#totalYape").val();
		var totalPlin  = $("#totalPlin").val() || 0;
		var totalCulqui  = $("#totalCulqui").val() || 0;
		var costoTotal = $("#costoTotal").val();

		//COBROS ALEXANDER FERNANDEZ 21-10-2020
		var cobroTotalContado  = $("#cobroTotalContado").val();
		var cobroTotalDeposito = $("#cobroTotalDeposito").val();
		var cobroTotalCheque   = $("#cobroTotalCheque").val();
		var cobroTotalTarjeta  = $("#cobroTotalTarjeta").val();
		var cobroTotalCupon    = $("#cobroTotalCupon").val();				
		var cobroTotalPlin    = $("#cobroTotalPlin").val() || 0;
		var cobroTotalCulqui    = $("#cobroTotalCulqui").val() || 0;

		//var montoTotalEfectivo =  parseFloat(montoInicial) + parseFloat(movCajIngreso) - parseFloat(movCajSalida) + parseFloat(totalContado) + parseFloat(cobroTotalContado);
		var montoTotalEfectivo =  parseFloat(montoInicial) + parseFloat(movCajIngreso) - parseFloat(movCajSalida) + parseFloat(totalContado);
		$("#montoTotalEfectivo").val(montoTotalEfectivo.toFixed(2));

		// Obtener ingresos de los campos
		var ingresoTributario = parseFloat($("#ingresoTributario").val());
		var ingresoNoTributario = parseFloat($("#ingresoNoTributario").val());
		var montoTotal = ingresoTributario + ingresoNoTributario;

		var montoTotalCobro = parseFloat(cobroTotalContado)+parseFloat(cobroTotalDeposito)+parseFloat(cobroTotalCheque)+parseFloat(cobroTotalTarjeta)+parseFloat(cobroTotalCupon)+parseFloat(cobroTotalPlin)+parseFloat(cobroTotalCulqui);
		var margenGanancia = montoTotal - parseFloat(costoTotal);

		$("#montoTotal").val(montoTotal.toFixed(2));
		$("#montoTotalCobro").val(montoTotalCobro.toFixed(2));
		$("#margenGanancia").val(margenGanancia.toFixed(2));

	}

	calcular();
	function selectRowsCajamoviento(){
	    $.ajax({
	        url: '<?= base_url()?>index.php/cajas/selectRowsCajamoviento',
	        method: 'POST',
	        dataType: 'HTML',
	        success: function(response){
	            $("#rowCajaMov").html(response);
	            $("#tablaCaja").DataTable({
                "lengthMenu": [[30, 50, -1], [30, 50, "All"]],
           		 });	            
	        }
	    });
  	}	


	$("#cerrarCaja").click(function(){

	var msg = 'Esta seguro de cerrar la caja?';
	$.confirm({
		title: 'Confirmar',
		content: msg,
		buttons: {
		confirm:{
		text:'aceptar',
		btnClass: 'btn-blue',
		action: function(){	
			$.ajax({
			url: '<?= base_url()?>index.php/cajas/guardarCierre',
			method: 'POST',
			dataType: 'JSON',
			data: $("#formCierreCaja").serialize(),
			success: function(response){
				if (response.status==2){
       				selectRowsCajamoviento();
					$("#modalCajaMovCierre").modal('hide');
					$(".btn_cerrar_cajaMov").removeClass().addClass("btn_agregar_cajaMov btn btn-primary");
					$("a.btn_agregar_cajaMov").attr("data-target","#modalCajaMov").removeAttr("data-id").text("Apertura");
				}}
			});
		}
		},
			cancel: function(){
			}
		}
	});
	});

</script>