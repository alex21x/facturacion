<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 14px;
            font-family: Arial, Helvetica, sans-serif;
            color: #1b2f6b;
            font-size: 11px;
            background: #fff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .sheet {
            border: 2px solid #204aa5;
            padding: 8px;
        }
        .header-block td {
            vertical-align: top;
        }
        .brand {
            width: 58%;
            border: 2px solid #204aa5;
            padding: 6px 8px;
        }
        .doc-box {
            width: 40%;
            border: 2px solid #204aa5;
            text-align: center;
            padding: 6px;
        }
        .doc-title {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 1px;
            line-height: 1;
            margin-top: 12px;
        }
        .doc-number {
            border: 2px solid #204aa5;
            margin: 10px 18px;
            padding: 6px;
            font-size: 22px;
            font-weight: bold;
            color: #b22b2b;
        }
        .date-grid {
            border: 2px solid #204aa5;
            margin: 0 18px 4px;
        }
        .date-grid td {
            border-right: 1px solid #204aa5;
            text-align: center;
            padding: 2px;
            font-size: 10px;
            font-weight: bold;
        }
        .date-grid td:last-child { border-right: 0; }
        .date-grid .v {
            height: 24px;
            font-size: 11px;
            font-weight: normal;
        }
        .logo {
            max-width: 220px;
            max-height: 80px;
            margin-bottom: 3px;
        }
        .company {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .small {
            font-size: 10px;
            line-height: 1.25;
        }
        .client {
            border: 2px solid #204aa5;
            border-top: 0;
            margin-top: 8px;
        }
        .client td {
            border-top: 1px solid #204aa5;
            padding: 5px 6px;
        }
        .client tr:first-child td { border-top: 0; }
        .label {
            font-weight: bold;
            margin-right: 4px;
        }
        .items {
            margin-top: 8px;
            border: 2px solid #204aa5;
        }
        .items th, .items td {
            border: 1px solid #204aa5;
            padding: 4px 5px;
            vertical-align: top;
        }
        .items th {
            text-align: center;
            font-size: 11px;
            font-weight: bold;
        }
        .c { text-align: center; }
        .r { text-align: right; }
        .desc { min-height: 16px; }
        .foot {
            margin-top: 6px;
        }
        .obs {
            width: 68%;
            border: 2px solid #204aa5;
            padding: 6px;
            min-height: 68px;
            vertical-align: top;
        }
        .total-wrap {
            width: 30%;
            vertical-align: top;
            text-align: right;
        }
        .total-line {
            font-size: 30px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-top: 22px;
            color: #204aa5;
        }
        .total-box {
            display: inline-block;
            min-width: 190px;
            border: 2px solid #204aa5;
            border-radius: 8px;
            margin-top: 4px;
            padding: 6px 10px;
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            color: #0f2f7b;
        }
        .note {
            margin-top: 8px;
            border: 1px solid #204aa5;
            border-radius: 10px;
            padding: 6px;
            font-size: 10px;
            color: #243f86;
        }
    </style>
</head>
<body>
<?php
    $numeroPedido = "NP-" . str_pad($nota->notap_correlativo, 6, "0", STR_PAD_LEFT);
    $ts = !empty($nota->notap_fecha) ? strtotime($nota->notap_fecha) : false;
    $fechaDoc = $ts ? date('d/m/Y', $ts) : '';
    $dia = $ts ? date('d', $ts) : '';
    $mes = $ts ? date('m', $ts) : '';
    $anio = $ts ? date('Y', $ts) : '';
    $clienteRazon = isset($cliente->razon_social) ? $cliente->razon_social : '';
    $clienteNombres = isset($cliente->nombres) ? $cliente->nombres : '';
    $clienteNombre = trim($clienteRazon . ' ' . $clienteNombres);
    $tipoCliente = isset($cliente->tipo_cliente_id) ? $cliente->tipo_cliente_id : 0;
    $docLabel = ($tipoCliente == 1) ? 'Doc. Ident.' : 'RUC';
    $docNro = isset($cliente->ruc) ? $cliente->ruc : '';
    $simbolo = isset($nota->simbolo) ? $nota->simbolo : 'S/';
    $monedaTxt = isset($nota->moneda) ? $nota->moneda : '';
?>

<div class="sheet">
    <table class="header-block">
        <tr>
            <td class="brand">
                <?php if (!empty($empresa->foto)): ?>
                    <img class="logo" src="<?php echo FCPATH; ?>images/<?php echo $empresa->foto; ?>" alt="logo">
                <?php endif; ?>
                <div class="company"><?php echo strtoupper($empresa->empresa); ?></div>
                <div class="small"><?php echo $empresa->domicilio_fiscal; ?></div>
                <div class="small">Telf: <?php echo $empresa->telefono_fijo; ?> / <?php echo $empresa->telefono_movil; ?></div>
                <?php if (isset($almacen_principal) && !empty($almacen_principal) && $almacen_principal->ver_direccion_comprobante == 1): ?>
                    <div class="small">Almacen: <?php echo $almacen_principal->alm_direccion; ?></div>
                <?php endif; ?>
            </td>
            <td style="width:2%"></td>
            <td class="doc-box">
                <div class="doc-title">NOTA DE PEDIDO</div>
                <div class="doc-number"><?php echo $numeroPedido; ?></div>
                <table class="date-grid">
                    <tr>
                        <td>DIA</td>
                        <td>MES</td>
                        <td>ANO</td>
                    </tr>
                    <tr>
                        <td class="v"><?php echo $dia; ?></td>
                        <td class="v"><?php echo $mes; ?></td>
                        <td class="v"><?php echo $anio; ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="client">
        <tr>
            <td style="width:72%"><span class="label">Senor(es):</span><?php echo $clienteNombre; ?></td>
            <td style="width:28%"><span class="label"><?php echo $docLabel; ?>:</span><?php echo $docNro; ?></td>
        </tr>
        <tr>
            <td><span class="label">Direccion:</span><?php echo $nota->notap_cliente_direccion; ?></td>
            <td><span class="label">Fecha:</span><?php echo $fechaDoc; ?></td>
        </tr>
        <tr>
            <td><span class="label">Vendedor:</span><?php echo $empleado->apellido_paterno . ' ' . $empleado->apellido_materno . ', ' . $empleado->nombre; ?></td>
            <td><span class="label">Moneda:</span><?php echo strtoupper($monedaTxt); ?></td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width:10%">CANT.</th>
                <th style="width:56%">DESCRIPCION</th>
                <th style="width:17%">P. UNIT.</th>
                <th style="width:17%">IMPORTE</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($nota->detalles as $item): ?>
                <tr>
                    <td class="c"><?php echo $item->notapd_cantidad; ?></td>
                    <td class="desc"><?php echo $item->notapd_descripcion; ?></td>
                    <td class="r"><?php echo $simbolo . ' ' . number_format((float)$item->notapd_precio_unitario, 2); ?></td>
                    <td class="r"><?php echo $simbolo . ' ' . number_format((float)$item->notapd_total, 2); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php
                $emptyRows = max(0, 12 - count($nota->detalles));
                for ($i = 0; $i < $emptyRows; $i++):
            ?>
                <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
            <?php endfor; ?>
        </tbody>
    </table>

    <table class="foot">
        <tr>
            <td class="obs">
                <span class="label">Observaciones:</span>
                <div><?php echo nl2br($nota->notap_observaciones); ?></div>
            </td>
            <td style="width:2%"></td>
            <td class="total-wrap">
                <div class="total-line">TOTAL <?php echo $simbolo; ?></div>
                <div class="total-box"><?php echo number_format((float)$nota->notap_total, 2); ?></div>
            </td>
        </tr>
    </table>

    <div class="note">
        Documento interno de pedido. Una vez salida la mercaderia no hay lugar a reclamo.
    </div>
</div>

</body>
</html>
