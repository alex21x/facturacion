<?php
  class Cajas_model extends CI_Model{
  
  public function __construct()
  {
    parent::__construct();
    date_default_timezone_set('America/Lima');
  }

  public function select($cajas_id = '') {


    $fechaApertura = isset($_POST['fechaApertura']) ? $_POST['fechaApertura'] : $_GET['fechaApertura'];
    $fechaCierre = isset($_POST['fechaCierre']) ? $_POST['fechaCierre'] : $_GET['fechaCierre']; 
    $vendedor    = isset($_POST['vendedor']) ? $_POST['vendedor'] : $_GET['vendedor'];


    if($fechaApertura != ''){      
        $fechaApertura =  (new DateTime($fechaApertura))->format('Y-m-d');        
        $this->db->where("DATE(caj.fecha) >=", $fechaApertura);
    }
    if($fechaCierre != ''){      
      $fechaCierre =  (new DateTime($fechaCierre))->format('Y-m-d');
      $this->db->where("DATE(caj.fechaCierre) <=", $fechaCierre);        
    }
    if($vendedor != ''){            
            $this->db->where('caj.empleado_id',$vendedor);
        }
    if($this->session->userdata('accesoEmpleado') != ''){
            $this->db->where('caj.empleado_id',$this->session->userdata('empleado_id'));
    }  


    if($cajas_id == ''){
     $rsjairo = $this->db->select('caj.id,saldo_inicial,saldo_final,DATE_FORMAT(caj.fecha,"%d-%m %h:%i") fecha,tct.tipo_cTransaccion,DATE_FORMAT(caj.fechaCierre,"%d-%m %h:%i") fechaCierre,tct.tipo_cTransaccion, totalContado, totalDeposito,totalCheque,totalTarjeta,totalCupon,totalCredito,totalTransferencia,totalYape,totalPlin,totalCulqui,cobroTotalContado,cobroTotalDeposito,cobroTotalCheque,cobroTotalTarjeta,cobroTotalCupon,cobroTotalPlin,cobroTotalCulqui,totalCobro,totalVenta,movCajIngreso,movCajSalida,CONCAT(epl.nombre," ",epl.apellido_paterno) empleado',false)
                        ->from("cajas caj")
                        ->join("tipo_ctransaccion tct","caj.tipo_transaccion_id = tct.id")
                        ->join('empleados epl','caj.empleado_id = epl.id')
                        ->order_by('caj.id','desc')
                        ->get()
                        ->result();

                        return $rsjairo;
	}
	else{
    $rsjairo=$this->db->select('caj.id,saldo_inicial,saldo_final,fecha,DATE_FORMAT(caj.fecha,"%d-%m %h:%i") fechaApertura,DATE_FORMAT(caj.fechaCierre,"%d-%m %h:%i") fechaCierre,totalContado,totalDeposito,totalCheque,totalTarjeta,totalCupon,totalCredito,totalTransferencia,totalYape,totalPlin,totalCulqui,cobroTotalContado,cobroTotalDeposito,cobroTotalCheque,cobroTotalTarjeta,cobroTotalCupon,cobroTotalPlin,cobroTotalCulqui,totalCobro,totalVenta,movCajIngreso,movCajSalida,CONCAT(epl.nombre," ",epl.apellido_paterno) empleado',false)
                               ->from("cajas caj") 
                               ->join("tipo_ctransaccion tct","caj.tipo_transaccion_id = tct.id")
                               ->join('empleados epl','caj.empleado_id = epl.id')                              
                               ->where("caj.id",$cajas_id)
                               ->get()
                               ->row();
                          return $rsjairo;
	}
}

public function guardarApertura(){  

    //echo $this->session->userdata('empleado_id');exit;
    $data = array('saldo_inicial'=>$_POST["saldo_inicial"],
                  'tipo_transaccion_id' => 1,
                  'empleado_id' => $this->session->userdata('empleado_id'),
                  'almacen_id'=> $this->session->userdata('almacen_id'),
                  'fecha' => date('Y-m-d H:i:s')
                );

    $this->db->insert("cajas",$data);
    $caja_id = $this->db->insert_id();

    return $caja_id;    
  }


  public function guardarCierre(){

        $data = array(
            'totalContado' => $_POST['totalContado'],
            'totalDeposito' => $_POST['totalDeposito'],
            'totalCheque'   => $_POST['totalCheque'],
            'totalTarjeta'   => $_POST['totalTarjeta'],
            'totalCupon'     => $_POST['totalCupon'],
            'totalCredito'   => $_POST['totalCredito'],
            'totalTransferencia'   => $_POST['totalTransferencia'],
            'totalYape'   => $_POST['totalYape'],
            'totalPlin'   => isset($_POST['totalPlin']) ? $_POST['totalPlin'] : 0,
            'totalCulqui'   => isset($_POST['totalCulqui']) ? $_POST['totalCulqui'] : 0,
            'cobroTotalContado'   => $_POST['cobroTotalContado'],
            'cobroTotalDeposito'   => $_POST['cobroTotalDeposito'],
            'cobroTotalCheque'   => $_POST['cobroTotalCheque'],
            'cobroTotalTarjeta'   => $_POST['cobroTotalTarjeta'],
            'cobroTotalCupon'   => $_POST['cobroTotalCupon'],
            'cobroTotalPlin'   => isset($_POST['cobroTotalPlin']) ? $_POST['cobroTotalPlin'] : 0,
            'cobroTotalCulqui'   => isset($_POST['cobroTotalCulqui']) ? $_POST['cobroTotalCulqui'] : 0,
            'saldo_final'   => $_POST['montoTotalEfectivo'],
            'totalVenta'    => $_POST['montoTotal'],
            'totalCobro'    => $_POST['montoTotalCobro'],
            'movCajIngreso' => $_POST['movCajIngreso'],
            'movCajSalida'  => $_POST['movCajSalida'],
            'fechaCierre'   => date('Y-m-d H:i:s'), // Corrección: formato 24 horas
            'tipo_transaccion_id' => 2
        );

    $this->db->where('id', $_POST['caja_id']);
    $this->db->update('cajas', $data);

    return TRUE;
  }


  public function ultimoRegCaja(){

        $this->db->limit(1);
        $this->db->where('almacen_id',$this->session->userdata('almacen_id'));
        $this->db->order_by('id','desc');
        $rsRow = $this->db->get('cajas')                          
                          ->row();
        return $rsRow;
  }


    //ALEXANDER FERNANDEZ 21/07/2020 - REPORTE PARA CIERRE DE CAJA
        public function selecReporteCaja_ct($fecha = ''){//COMPROBANTES TRIBUTARIOS
                $alm = $this->session->userdata('almacen_id');
                $fechaCierre = $this->_getFechaCierre($fecha, $alm);
                $rsComprobante = $this->db->select("sum(cmp.monto) montoTotal,tpg.tipo_pago tipo_pago")
                        ->from('comprobantes com')
                        ->join('comprobante_pagos cmp','cmp.comprobante_id = com.id')
                        ->join('tipo_pagos tpg','cmp.tipo_pago_id =  tpg.id')
                        ->where('com.fecha_de_emision >',$fecha)
                        ->where('com.fecha_de_emision <=',$fechaCierre)
                        ->where('venta_almacen_id',$alm)
                        ->where('com.anulado',0)
                        ->where('com.eliminado',0)
                        // para que no sume las notas de credito de boletas
                        ->where('com.tipo_documento_id !=',9)
                        // para que no sume las notas de credito de facturas
                        ->where('com.tipo_documento_id !=',7)
                        ->group_by('cmp.tipo_pago_id')
                        ->get()
                        ->result_array();
                return $rsComprobante;      
        }


    public function selecReporteCaja_np($fechaApertura = ''){//NOTAS DE PEDIDO        
        $alm = $this->session->userdata('almacen_id');
        $fechaCierre = $this->_getFechaCierre($fechaApertura, $alm);
        $rsComprobante = $this->db->select("SUM(cmp.monto) montoTotal,tpg.tipo_pago tipo_pago")
            ->from('nota_pedido npe')
            ->join('nota_pagos cmp','cmp.nota_id = npe.notap_id')
            ->join('tipo_pagos tpg','cmp.tipo_pago_id =  tpg.id')
            ->where('npe.notap_fecha >' , $fechaApertura)
            ->where('npe.notap_fecha <=', $fechaCierre)
            ->where('notap_almacen',$alm)
            ->where('npe.notap_estado',1)
            ->group_by('cmp.tipo_pago_id')
            ->get()
            ->result_array();
        return $rsComprobante;
    }

    public function selectReporteCobros($fechaApertura = ''){
        $alm = $this->session->userdata('almacen_id');
        $fechaCierre = $this->_getFechaCierre($fechaApertura, $alm);
        $rsCobro =  $this->db->select('SUM(cob.monto) montoTotal,tpg.tipo_pago tipo_pago')
            ->from('cobros cob')
            ->join('tipo_pagos tpg','cob.tipo_pago_id =  tpg.id')
            ->where('cob.fecha >',$fechaApertura)
            ->where('cob.fecha <=', $fechaCierre)
            ->where('cob.estado',ST_ACTIVO)
            ->where('cob.almacen_id',$alm)
            ->group_by('cob.tipo_pago_id')
            ->get()
            ->result_array();
        return $rsCobro;
    }



    //CAMBIO 10-02-2021 TRIBUTARIOS - ALEXANDER FERNANDEZ
    public function selectCambio_ct($fechaApertura = ''){
        $alm = $this->session->userdata('almacen_id');        
        $fechaCierre = $this->_getFechaCierre($fechaApertura, $alm);
        $rsCambio = $this->db->select('SUM(com.cambio) totalCambio')
                             ->from("comprobantes com")
                             ->where('com.fecha_de_emision >',$fechaApertura)
                             ->where('com.fecha_de_emision <', $fechaCierre)
                             ->where('venta_almacen_id',$alm)
                             ->where('com.anulado',0)
                             ->where('com.eliminado',0)                             
                             ->get()
                             ->row();
        return $rsCambio->totalCambio;
    }

    //CAMBIO 10-02-2021 NO TRIBUTARIOS - ALEXANDER FERNANDEZ
    public function selectCambio_np($fechaApertura = ''){    
        $alm = $this->session->userdata('almacen_id');        
        $fechaCierre = $this->_getFechaCierre($fechaApertura, $alm);
        $rsCambio = $this->db->select('SUM(npe.notap_cambio) totalCambio')
                             ->from("nota_pedido npe")
                             ->where('npe.notap_fecha >' , $fechaApertura)
                             ->where('npe.notap_fecha <', $fechaCierre)
                             ->where('notap_almacen',$alm)
                             ->where('npe.notap_estado',1)
                             ->get()
                             ->row();
        return $rsCambio->totalCambio;                             
    }

    private function _getValue($obj, $key, $def = 0) {
        return (isset($obj->$key) && $obj->$key) ? $obj->$key : $def;
    }

    private function _getTotales($fecha, $tipo) {
        $alm = $this->session->userdata('almacen_id');        
        $fechaCierre = $this->_getFechaCierre($fecha, $alm);
        if ($tipo === 'costo') {
            $t = $this->_getValue($this->db->select('SUM(COALESCE(ite.totalCosto, 0)) AS total', FALSE)
                ->from('comprobantes com')
                ->join('items ite', 'ite.comprobante_id = com.id', 'left')
                ->where('com.fecha_de_emision >', $fecha)
                ->where('com.fecha_de_emision <', $fechaCierre)
                ->where('com.anulado', 0)
                ->where('com.eliminado', 0)
                ->where('com.venta_almacen_id', $alm)
                ->get()->row(), 'total');
            $nt = $this->_getValue($this->db->select('SUM(COALESCE(npd.notapd_totalCosto, 0)) AS total', FALSE)
                ->from('nota_pedido_detalle npd')
                ->join('nota_pedido np', 'np.notap_id = npd.notapd_notap_id')
                ->where('np.notap_fecha >', $fecha)
                ->where('np.notap_fecha <', $fechaCierre)
                ->where('np.notap_estado', 1)
                ->where('np.notap_almacen', $alm)
                ->get()->row(), 'total');
        } else {
            $t = $this->_getValue($this->db->select('SUM(COALESCE(com.total_a_pagar, 0)) AS total', FALSE)
                ->from('comprobantes com')
                ->where('com.fecha_de_emision >', $fecha)
                ->where('com.fecha_de_emision <', $fechaCierre)
                ->where('com.anulado', 0)
                ->where('com.eliminado', 0)
                ->where('com.venta_almacen_id', $alm)
                ->get()->row(), 'total');
            $nt = $this->_getValue($this->db->select('SUM(COALESCE(np.notap_total, 0)) AS total', FALSE)
                ->from('nota_pedido np')
                ->where('np.notap_fecha >', $fecha)
                ->where('np.notap_fecha <', $fechaCierre)
                ->where('np.notap_estado', 1)
                ->where('np.notap_almacen', $alm)->get()->row(), 'total');
        }
        return array($t, $nt, $t + $nt);
    }
    /**
     * Helper to get fechaCierre for a given fecha and almacen
     */
    private function _getFechaCierre($fecha, $almacen_id) {
        $caja = $this->db->select('fechaCierre')->from('cajas')->where('fecha <=', $fecha)->where('almacen_id', $almacen_id)->order_by('id', 'desc')->limit(1)->get()->row();
        return ($caja && $caja->fechaCierre) ? $caja->fechaCierre : date('Y-m-d H:i:s');
    }

    public function selectCostoTotal($fecha) {
        list($t, $nt, $tot) = $this->_getTotales($fecha, 'costo');
        return array('costoTributario' => number_format($t, 2, '.', ''),
                     'costoNoTributario' => number_format($nt, 2, '.', ''),
                     'costoTotal' => number_format($tot, 2, '.', ''));
    }

    public function selectIngresoTotal($fecha) {
        list($t, $nt, $tot) = $this->_getTotales($fecha, 'ingreso');
        return array('ingresoTributario' => number_format($t, 2, '.', ''),
                     'ingresoNoTributario' => number_format($nt, 2, '.', ''),
                     'ingresoTotal' => number_format($tot, 2, '.', ''));
    }

    public function selectDetalleProductos($fecha) {
        $alm = $this->session->userdata('almacen_id');
        // Obtener fechas de apertura y cierre desde la caja activa
        $caja = $this->db->select('fecha, fechaCierre')->from('cajas')->where('fecha <=', $fecha)->where('almacen_id', $alm)->order_by('id', 'desc')->limit(1)->get()->row();
        $fechaApertura = $caja ? $caja->fecha : $fecha;
        //var_dump($caja);exit();
        $fechaCierre = $caja && $caja->fechaCierre ? $caja->fechaCierre : date('Y-m-d H:i:s');

        // Productos de comprobantes tributarios, incluyendo productos sin stock (servicios)
        $tributarios = $this->db
            ->select('IFNULL(pro.prod_nombre, ite.descripcion) prod_nombre, ite.cantidad, ite.importe precio_venta_unitario, 
                     IF(ite.producto_id=0,0,ite.importeCosto) precio_costo_unitario, ite.totalVenta, IF(ite.producto_id=0,0,ite.totalCosto) totalCosto, 
                     ite.producto_id, CONCAT(com.serie, "-", com.numero) comprobante, "Tributario" tipo, 
                     GROUP_CONCAT(DISTINCT tpg.tipo_pago SEPARATOR ", ") as tipo_pago', FALSE)
            ->from('comprobantes com')
            ->join('items ite', 'ite.comprobante_id = com.id')
            ->join('productos pro', 'pro.prod_id = ite.producto_id', 'left')
            ->join('comprobante_pagos cmp', 'cmp.comprobante_id = com.id', 'left')
            ->join('tipo_pagos tpg', 'tpg.id = cmp.tipo_pago_id', 'left')
            ->where('com.fecha_de_emision >=', $fechaApertura)
            ->where('com.fecha_de_emision <=', $fechaCierre)
            ->where('com.anulado', 0)
            ->where('com.eliminado', 0)
            ->where('com.venta_almacen_id', $alm)
            ->group_by('ite.id')
            ->get()->result_array();

        // Productos de notas de pedido (no tributarios), incluyendo servicios (producto_id = 0)
        $no_tributarios = $this->db
            ->select('IFNULL(pro.prod_nombre, npd.notapd_descripcion) prod_nombre, npd.notapd_cantidad cantidad, 
                     (npd.notapd_totalVenta / npd.notapd_cantidad) precio_venta_unitario,
                     IF(npd.notapd_producto_id=0,0,(npd.notapd_totalCosto / npd.notapd_cantidad)) precio_costo_unitario,
                     npd.notapd_totalVenta totalVenta, IF(npd.notapd_producto_id=0,0,npd.notapd_totalCosto) totalCosto, 
                     npd.notapd_producto_id as producto_id, CONCAT("NP-", np.notap_correlativo) comprobante, "No Tributario" tipo, 
                     GROUP_CONCAT(DISTINCT tpg.tipo_pago SEPARATOR ", ") as tipo_pago', FALSE)
            ->from('nota_pedido_detalle npd')
            ->join('nota_pedido np', 'np.notap_id = npd.notapd_notap_id')
            ->join('productos pro', 'pro.prod_id = npd.notapd_producto_id', 'left')
            ->join('nota_pagos npa', 'npa.nota_id = np.notap_id', 'left')
            ->join('tipo_pagos tpg', 'tpg.id = npa.tipo_pago_id', 'left')
            ->where('np.notap_fecha >=', $fechaApertura)
            ->where('np.notap_fecha <=', $fechaCierre)
            ->where('np.notap_estado', 1)
            ->where('np.notap_almacen', $alm)
            ->group_by('npd.notapd_id')
            ->get()->result_array();

        // Ya no es necesario corregir en PHP, se hace en la query

        return array_merge($tributarios, $no_tributarios);
    }
}