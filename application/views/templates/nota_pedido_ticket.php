<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Nota de Pedido</title>
    <style>
        @page {
            size: 80mm auto;
            margin: 2.5mm 2mm;
        }
        html, body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #1b2f6b;
            font-size: 9px;
            width: 76mm;
        }
        * { box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; }
        .ticket { border: 1px solid #204aa5; padding: 3px; }
        .box { border: 1px solid #204aa5; margin-bottom: 3px; }
        .head td { vertical-align: top; }
        .brand { width: 56%; padding: 3px; }
        .doc { width: 42%; padding: 3px; text-align: center; }
        .logo { max-width: 100%; max-height: 46px; margin-bottom: 2px; }
        .empresa { font-size: 10px; font-weight: bold; text-transform: uppercase; line-height: 1.1; }
        .small { font-size: 8px; line-height: 1.2; }
        .doc-title { font-size: 10px; font-weight: bold; line-height: 1.1; }
        .doc-num {
            border: 1px solid #204aa5;
            margin-top: 3px;
            padding: 2px 1px;
            color: #b22b2b;
            font-size: 10px;
            font-weight: bold;
        }
        .date-grid { margin-top: 3px; border: 1px solid #204aa5; }
        .date-grid td {
            border-right: 1px solid #204aa5;
            text-align: center;
            font-size: 7px;
            padding: 1px;
        }
        .date-grid td:last-child { border-right: 0; }
        .date-grid .v { font-size: 8px; font-weight: bold; min-height: 12px; }
        .cliente td { border-top: 1px solid #204aa5; padding: 2px; font-size: 8px; }
        .cliente tr:first-child td { border-top: 0; }
        .lbl { font-weight: bold; }
        .items th, .items td { border: 1px solid #204aa5; padding: 2px 1px; }
        .items th { font-size: 7px; text-align: center; }
        .items td { font-size: 8px; }
        .items tbody tr { height: 14px; }
        .c { text-align: center; }
        .r { text-align: right; }
        .obs { border: 1px solid #204aa5; padding: 2px; min-height: 24px; font-size: 8px; }
        .total-title { text-align: right; font-size: 11px; font-weight: bold; color: #204aa5; margin-top: 4px; }
        .total-box {
            border: 1px solid #204aa5;
            border-radius: 4px;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            padding: 3px;
            margin-top: 2px;
        }
        .foot { border: 1px solid #204aa5; border-radius: 8px; margin-top: 4px; padding: 3px; text-align: center; font-size: 7px; }
        .mono { font-family: "Courier New", Courier, monospace; letter-spacing: 0.3px; }
    </style>
</head>
<body>
<?php
    $numeroPedido = "NP-" . str_pad($nota->notap_correlativo, 6, "0", STR_PAD_LEFT);
    $ts = !empty($nota->notap_fecha) ? strtotime($nota->notap_fecha) : false;
    $fechaDoc = $ts ? date('d/m/Y H:i', $ts) : '';
    $dia = $ts ? date('d', $ts) : '';
    $mes = $ts ? date('m', $ts) : '';
    $anio = $ts ? date('Y', $ts) : '';
    $clienteRazon = isset($cliente->razon_social) ? $cliente->razon_social : '';
    $clienteNombres = isset($cliente->nombres) ? $cliente->nombres : '';
    $clienteNombre = trim($clienteRazon . ' ' . $clienteNombres);
    $simbolo = isset($nota->simbolo) ? $nota->simbolo : 'S/';
?>

<div class="ticket mono">
    <table class="head box">
        <tr>
            <td class="brand">
                <?php if (!empty($empresa->foto)): ?>
                    <img class="logo" src="<?php echo FCPATH; ?>images/<?php echo $empresa->foto; ?>" alt="logo">
                <?php endif; ?>
                <div class="empresa"><?php echo $empresa->empresa; ?></div>
                <div class="small"><?php echo $empresa->domicilio_fiscal; ?></div>
            </td>
            <td class="doc">
                <div class="doc-title">NOTA<br>DE PEDIDO</div>
                <div class="doc-num"><?php echo $numeroPedido; ?></div>
                <table class="date-grid">
                    <tr><td>DIA</td><td>MES</td><td>ANO</td></tr>
                    <tr><td class="v"><?php echo $dia; ?></td><td class="v"><?php echo $mes; ?></td><td class="v"><?php echo $anio; ?></td></tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="cliente box">
        <tr>
            <td><span class="lbl">Senor(es):</span> <?php echo $clienteNombre; ?></td>
        </tr>
        <tr>
            <td><span class="lbl">Doc. Ident.:</span> <?php echo isset($cliente->ruc) ? $cliente->ruc : ''; ?></td>
        </tr>
        <tr>
            <td><span class="lbl">Direccion:</span> <?php echo $nota->notap_cliente_direccion; ?></td>
        </tr>
        <tr>
            <td><span class="lbl">Fecha:</span> <?php echo $fechaDoc; ?></td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width:10%">C</th>
                <th style="width:48%">DESCRIPCION</th>
                <th style="width:20%">P.U.</th>
                <th style="width:22%">IMP</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($nota->detalles as $item): ?>
            <tr>
                <td class="c"><?php echo $item->notapd_cantidad; ?></td>
                <td><?php echo $item->notapd_descripcion; ?></td>
                <td class="r"><?php echo number_format((float)$item->notapd_precio_unitario, 2); ?></td>
                <td class="r"><?php echo number_format((float)$item->notapd_total, 2); ?></td>
            </tr>
            <?php endforeach; ?>
            <?php
                $emptyRows = max(0, 6 - count($nota->detalles));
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

    <div class="obs"><span class="lbl">Observaciones:</span> <?php echo nl2br($nota->notap_observaciones); ?></div>

    <div class="total-title">TOTAL <?php echo $simbolo; ?></div>
    <div class="total-box"><?php echo number_format((float)$nota->notap_total, 2); ?></div>

    <div class="foot">Documento interno de pedido. No valido como comprobante de pago.</div>
</div>
</body>
</html>
