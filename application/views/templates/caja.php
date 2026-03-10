
<style type="text/css">
	
.cabecera{
	text-align: center;
}
.detalle{
	text-align: right;
}
</style>

<table class="cabecera">
	<tr>
		<td><img src="<?PHP echo FCPATH;?>images/<?php echo $empresa['foto'];?>" height="160" width="380" style="text-align:center;" border="0"></td></tr>
	<tr>
		<td><?php echo $empresa['ruc'];?></td></tr>
	<tr>
		<td><?php echo $empresa['empresa'];?></td></tr>
	<tr>
		<td><?php echo $empresa['domicilio_fiscal'];?></td></tr>
	<tr>
		<td><?php echo $caja->empleado;?></td></tr>
	<tr>
		<td><?php echo $this->session->userdata('almacen_nom');?></td></tr>
</table>

<h2>REPORTE DE CAJA</h2>
<table class="detalle">
	<tr>		
		<td>Fecha apertura :</td>
		<td><?=$caja->fechaApertura?></td>
	</tr>	
	<tr>		
		<td>Fecha cierre :</td>
		<td><?=$caja->fechaCierre?></td>
	</tr>
	<tr>		
		<td colspan="2">-------------------</td>		
	</tr>
	<tr>		
		<td>Saldo Inicial :</td>
		<td><?= $caja->saldo_inicial?></td>		
	</tr>	
	<tr>		
		<td colspan="2">-------------------</td>		
	</tr>
	<tr>		
		<td>Total Efectivo :</td>
		<td><?= $caja->totalContado?></td>
	</tr>	
	<tr>		
		<td>Total Desposito :</td>
		<td><?= $caja->totalDeposito?></td>
	</tr>	
	<tr>		
		<td>Total Cheque :</td>
		<td><?= $caja->totalCheque?></td>
	</tr>	
	<tr>		
		<td>Total Tarjeta :</td>
		<td><?= $caja->totalTarjeta?></td>
	</tr>	
	<tr>		
		<td>Total Cupón :</td>
		<td><?= $caja->totalCupon?></td>
	</tr>
    <tr>		
		<td>Total Crédito :</td>
		<td><?= $caja->totalCredito?></td>
	</tr>
	<tr>		
		<td>Total Transferencia :</td>
		<td><?= $caja->totalTransferencia?></td>
	</tr>
	<tr>		
		<td>Total Yape :</td>
		<td><?= $caja->totalYape?></td>
	</tr>
	<tr>
		<td>Total Plin :</td>
		<td><?= $caja->totalPlin ?? '0.00'?></td>
	</tr>
	<tr>
		<td>Total Culqui :</td>
		<td><?= $caja->totalCulqui ?? '0.00'?></td>
	</tr>
	<tr>
		<td>Total Otros :</td>
		<td><?= $caja->totalOtros ?? '0.00'?></td>
	</tr>
	<tr>		
		<td colspan="2">-------------------</td>		
	</tr>
	<tr>		
		<td>Ingresos Tributarios :</td>
		<td><?= number_format($ingresoTributario, 2, '.', ',');?></td>
	</tr>
	<tr>		
		<td>Ingresos No Tributarios :</td>
		<td><?= number_format($ingresoNoTributario, 2, '.', ',');?></td>
	</tr>
	<tr>		
		<td>Total de Ingresos :</td>
		<td><?= number_format($ingresoTotal, 2, '.', ',');?></td>
	</tr>
	<tr>		
		<td colspan="2">-------------------</td>		
	</tr>
	<tr>		
		<td>Costos Tributarios :</td>
		<td><?= number_format($costoTributario, 2, '.', ',');?></td>
	</tr>
	<tr>		
		<td>Costos No Tributarios :</td>
		<td><?= number_format($costoNoTributario, 2, '.', ',');?></td>
	</tr>
	<tr>		
		<td>Total de Costos :</td>
		<td><?= number_format($costoTotal, 2, '.', ',');?></td>
	</tr>
	<tr>		
		<td colspan="2">-------------------</td>		
	</tr>
	<tr>		
		<td><strong>Margen de Ganancia :</strong></td>
		<td><strong><?= number_format($margenGanancia, 2, '.', ',');?></strong></td>
	</tr>
	<tr>		
		<td colspan="2">-------------------</td>		
	</tr>
	<!--<tr>		
		<td>COBROS</td>
		<td>&nbsp;</td>	
	</tr>
	<tr>		
		<td>Total Efectivo :</td>
		<td><?= $caja->cobroTotalContado?></td>
	</tr>	
	<tr>		
		<td>Total Desposito :</td>
		<td><?= $caja->cobroTotalDeposito?></td>
	</tr>	
	<tr>		
		<td>Total Cheque :</td>
		<td><?= $caja->cobroTotalCheque?></td>
	</tr>	
	<tr>		
		<td>Total Tarjeta :</td>
		<td><?= $caja->cobroTotalTarjeta?></td>
	</tr>	
	<tr>		
		<td>Total Cupón :</td>
		<td><?= $caja->cobroTotalCupon?></td>
	</tr>
	<tr>
		<td>Total Plin :</td>
		<td><?= $caja->cobroTotalPlin ?? '0.00'?></td>
	</tr>
	<tr>
		<td>Total Culqui :</td>
		<td><?= $caja->cobroTotalCulqui ?? '0.00'?></td>
	</tr>

	<tr>		
		<td>Total Cobro :</td>
		<td><?= $caja->totalCobro?></td>
	</tr>
	<tr>		
		<td colspan="2">-------------------</td>		
	</tr>-->
	<tr>		
		<td>Total Ingreso :</td>
		<td><?= $caja->movCajIngreso?></td>
	</tr>
	<tr>		
		<td>Total Gastos :</td>
		<td><?= $caja->movCajSalida?></td>
	</tr>	
	<tr>		
		<td>Total Efectivo :</td>
		<td><?= number_format($caja->totalContado + $caja->movCajIngreso - $caja->movCajSalida,2);?></td>
	</tr>	
	<tr>		
		<td colspan="2">-------------------</td>		
	</tr>
	<tr>		
		<td>Saldo Final :</td>
		<td><?= $caja->saldo_final?></td>
	</tr>
	
</table>

<h2>Movimientos de Caja</h2>
<style>
	.tabla-movimientos-caja {
		font-size: 9px;
		width: 100%;
		border-collapse: collapse;
	}
</style>
<table border="1" cellpadding="2" cellspacing="0" class="tabla-movimientos-caja">
<thead>
<tr style="background-color: #f0f0f0; font-weight: bold;">
<th>Fecha</th>
<th>Tipo</th>
<th>Descripción</th>
<th>Monto</th>
</tr>
</thead>
<tbody>
<?PHP 
		if (!empty($movimientosCaja)) {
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
		}
?>
</tbody>
</table>

<h2>DETALLE DE GANANCIA POR PRODUCTO</h2>
<style>
	/* Ajuste tabla detalle productos para PDF */
	.tabla-detalle-producto {
		font-size: 9px;
		width: 100%;
		border-collapse: collapse;
		table-layout: fixed;
		word-break: break-word;
	}
	.tabla-detalle-producto th, .tabla-detalle-producto td {
		padding: 1px 2px;
		text-align: center;
		vertical-align: middle;
		word-break: break-word;
	}
	.tabla-detalle-producto th:nth-child(1), .tabla-detalle-producto td:nth-child(1) { width: 16%; }
	.tabla-detalle-producto th:nth-child(2), .tabla-detalle-producto td:nth-child(2) { width: 5%; }
	.tabla-detalle-producto th:nth-child(3), .tabla-detalle-producto td:nth-child(3) { width: 9%; }
	.tabla-detalle-producto th:nth-child(4), .tabla-detalle-producto td:nth-child(4) { width: 9%; }
	.tabla-detalle-producto th:nth-child(5), .tabla-detalle-producto td:nth-child(5) { width: 11%; }
	.tabla-detalle-producto th:nth-child(6), .tabla-detalle-producto td:nth-child(6) { width: 11%; }
	.tabla-detalle-producto th:nth-child(7), .tabla-detalle-producto td:nth-child(7) { width: 11%; }
	.tabla-detalle-producto th:nth-child(8), .tabla-detalle-producto td:nth-child(8) { width: 9%; }
	.tabla-detalle-producto th:nth-child(9), .tabla-detalle-producto td:nth-child(9) { width: 9%; }
</style>
<table border="1" cellpadding="2" cellspacing="0" class="tabla-detalle-producto">
<thead>
<tr style="background-color: #f0f0f0; font-weight: bold;">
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
			$cantidad = floatval($prod['cantidad'] ?? 0);
			$venta = floatval($prod['totalVenta'] ?? 0);
			// Si producto_id = 0, P.C. Unitario y Total Costo deben ser 0
			$pcu = (isset($prod['producto_id']) && $prod['producto_id'] == 0) ? 0 : floatval($prod['precio_costo_unitario']);
			$costo = (isset($prod['producto_id']) && $prod['producto_id'] == 0) ? 0 : floatval($prod['totalCosto']);
			$ganancia = $venta - $costo;
			$pvu = floatval($prod['precio_venta_unitario'] ?? 0);
			echo '<tr>';
			echo '<td>' . htmlspecialchars($prod['prod_nombre']) . '</td>';
			echo '<td style="text-align: right;">' . number_format($cantidad, 2, '.', ',') . '</td>';
			echo '<td style="text-align: right;">S/. ' . number_format($pvu, 2, '.', ',') . '</td>';
			echo '<td style="text-align: right;">S/. ' . number_format($pcu, 2, '.', ',') . '</td>';
			echo '<td style="text-align: right;">S/. ' . number_format($venta, 2, '.', ',') . '</td>';
			echo '<td style="text-align: right;">S/. ' . number_format($costo, 2, '.', ',') . '</td>';
			echo '<td style="text-align: right; font-weight: bold; color: #28a745;">S/. ' . number_format($ganancia, 2, '.', ',') . '</td>';
			echo '<td>' . htmlspecialchars($prod['comprobante']) . '</td>';
			echo '<td>' . htmlspecialchars($prod['tipo']) . '</td>';
			echo '<td>' . (!empty($prod['tipo_pago']) ? htmlspecialchars($prod['tipo_pago']) : '-') . '</td>';
			echo '</tr>';
		}
	} else {
		echo '<tr><td colspan="10" style="text-align: center;">No hay productos vendidos</td></tr>';
	}
?>
</tbody>
</table>

