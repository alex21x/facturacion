<style>
    html, body {
                margin: 0;
                padding: 0;
                font-family: sans-serif;
    }
    .cabecera, h2{
      text-align: center;
      font-size: 5px;
    }
    .detalle{
      text-align: right;
      margin-left: 10px;
      font-size: 5px;
    }        
    
</style> 

<html>        
  
  <table class="cabecera">
  <tr>
    <td><img src="<?PHP echo FCPATH;?>images/<?php echo $empresa['foto'];?>" height="80" width="100%" style="text-align:center;" border="0"></td></tr>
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

<h2 class="datos_titulo1">REPORTE DE CAJA</h2>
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
    <td>Total Venta :</td>
    <td><?= $caja->totalVenta?></td>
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
  </tr>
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

<!--<h2 class="datos_titulo1">DETALLE DE PRODUCTOS</h2>
<table class="detalle" style="width: 100%; font-size: 6px; border-collapse: collapse;">
  <tr style="background-color: #f0f0f0; font-weight: bold; border-bottom: 1px solid #000;">
    <td style="padding: 2px; border: 1px solid #000; width: 35%;">Producto</td>
    <td style="padding: 2px; border: 1px solid #000; text-align: center; width: 8%;">Cant</td>
    <td style="padding: 2px; border: 1px solid #000; text-align: right; width: 12%;">V.Unit</td>
    <td style="padding: 2px; border: 1px solid #000; text-align: right; width: 12%;">C.Unit</td>
    <td style="padding: 2px; border: 1px solid #000; text-align: right; width: 12%;">V.Tot</td>
    <td style="padding: 2px; border: 1px solid #000; text-align: right; width: 12%;">G</td>
    <td style="padding: 2px; border: 1px solid #000; text-align: center; width: 9%;">T</td>
  </tr>-->
  <?PHP 
    /*if (!empty($detalleProductos)) {
      foreach ($detalleProductos as $prod) {
        $cantidad = floatval($prod['cantidad'] ?? 0);
        $venta = floatval($prod['totalVenta'] ?? 0);
        $costo = floatval($prod['totalCosto'] ?? 0);
        $ganancia = $venta - $costo;
        $pvu = floatval($prod['precio_venta_unitario'] ?? 0);
        $pcu = floatval($prod['precio_costo_unitario'] ?? 0);
        
        echo '<tr style="border-bottom: 1px solid #ccc;">';
        echo '<td style="padding: 2px; border: 1px solid #ddd;">' . htmlspecialchars(substr($prod['prod_nombre'], 0, 20)) . '</td>';
        echo '<td style="padding: 2px; border: 1px solid #ddd; text-align: center;">' . number_format($cantidad, 0) . '</td>';
        echo '<td style="padding: 2px; border: 1px solid #ddd; text-align: right;">' . number_format($pvu, 2) . '</td>';
        echo '<td style="padding: 2px; border: 1px solid #ddd; text-align: right;">' . number_format($pcu, 2) . '</td>';
        echo '<td style="padding: 2px; border: 1px solid #ddd; text-align: right;">' . number_format($venta, 2) . '</td>';
        echo '<td style="padding: 2px; border: 1px solid #ddd; text-align: right;">' . number_format($ganancia, 2) . '</td>';
        echo '<td style="padding: 2px; border: 1px solid #ddd; text-align: center;">' . (strpos($prod['tipo'], 'No') !== false ? 'NT' : 'T') . '</td>';
        echo '</tr>';
      }
    } else {
      echo '<tr><td colspan="7" style="padding: 2px; border: 1px solid #ddd; text-align: center;">No hay productos</td></tr>';
    }*/
  ?>
</table>             
</html>