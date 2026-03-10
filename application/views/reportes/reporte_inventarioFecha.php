<style type="text/css">
	label{
		width: 100%;
	}
</style>

<br><br>
<script type="text/javascript">
	$(document).ready(function(){
		$("#fecha_desde").datepicker();
		$("#fecha_hasta").datepicker();

		$("#producto").autocomplete({
			source: '<?= base_url()?>index.php/comprobantes/buscador_itemC',
			minLength: 2,
			select: function(event,ui){
				var data_pro = '<input type="hidden" name="producto_id" id="producto_id" value="'+ ui.item.id+'">';
				$("#data_pro").html(data_pro);
			}
		});
	});
</script>

<div class="container">
	<h3>INVENTARIO POR FECHA (KARDEX)</h3><br>
	<form id="formReporteInventario">
		<div class="row text-left">
			<div class="col-xs-12 col-md-3 col-lg-3">
				<label>Almacén
					<select class="form-control" name="almacen" id="almacen">
						<?PHP foreach($almacenes as $value){?>
						<option value="<?= $value->alm_id?>" <?php if($this->session->userdata('almacen_id') == $value->alm_id){ echo 'selected'; } ?>><?= $value->alm_nombre?></option>
						<?PHP }?>
					</select>
				</label>
			</div>
			<div class="col-xs-12 col-md-2 col-lg-2">
				<label>Fecha desde
					<input type="text" class="form-control" name="fecha_desde" id="fecha_desde" autocomplete="off">
				</label>
			</div>
			<div class="col-xs-12 col-md-2 col-lg-2">
				<label>Fecha hasta
					<input type="text" class="form-control" name="fecha_hasta" id="fecha_hasta" autocomplete="off">
				</label>
			</div>
			<div class="col-xs-12 col-md-3 col-lg-3">
				<label>Producto
					<input type="text" class="form-control" name="producto" id="producto" placeholder="Buscar por código o descripción">
					<div id="data_pro"><input type="hidden" name="producto_id" id="producto_id" value=""></div>
				</label>
			</div>
			<div class="col-xs-12 col-md-2 col-lg-2"><br>
				<a id="buscarReporte" href="#" class="btn btn-primary btn-sm">BUSCAR</a>
				<a id="limpiarReporte" href="#" class="btn btn-default btn-sm">LIMPIAR</a>
			</div>
		</div>
	</form>
</div>

<div class="container-fluid">
	<br>
	<div class="col-xs-12 col-md-12 col-lg-12">
		<div id="contenido"></div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){

		function buscarReporte(){
			$.ajax({
				url: '<?= base_url()?>index.php/reportes/reporte_inventarioFecha_bs',
				dataType: 'HTML',
				method: 'POST',
				data: $("#formReporteInventario").serialize(),
				success: function(response){
					$("#contenido").html(response);
				}
			});
		}

		$(document).on('click','#buscarReporte',function(e){
			e.preventDefault();
			buscarReporte();
		});

		$(document).on('click','#limpiarReporte',function(e){
			e.preventDefault();
			$("#formReporteInventario")[0].reset();
			$("#producto_id").val('');
			$("#contenido").html('');
		});
	});
</script>
