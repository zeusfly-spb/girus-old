<?php
/*
	$dtype = new Report_Dimension();
	foreach(self::getTypes() as $key => $names)
		$dtype->add($key, $names[0]);
	$dstatus = new Report_Dimension();
	foreach(self::getStatuses() as $key => $name)
		$dstatus->add($key, $name);
	$value = new Report_Sum();
	$value1 = new Report_Max();
	$value->name = 'Сумма';
	$value1->name = 'Максимум';
	$report = new Report_Cross($dtype, $dstatus, [$value, $value1]);
	foreach($list as $l){
		$report->add($l->type, $l->status, [$l->count, $l->count]);
	}
	echo $report->toHtml();

*/
class Report_Cross{
	private $x;
	private $y;
	private $vals;
	private $data;
	private $total;
	private $xtotal;
	private $ytotal;

	public function __construct($x, $y, $vals){
		$this->x = $x;
		$this->y = $y;
		$this->vals = $vals;
		$this->data = [];
		$this->total = [];
		$this->xtotal = [];
		$this->ytotal = [];

	}
	
	public function add($x, $y, $data){
		$count = count($data);  
		if($count != count($this->vals))
			throw new Exception('Invalid data length');		
		for($i = 0; $i < $count; $i++){ 
			$d = $data[$i];
			$value = $this->vals[$i];
			if(! isset($this->data[$x])) $this->data[$x] = [];
			if(! isset($this->data[$x][$y])) $this->data[$x][$y] = [];
			if(! isset($this->xtotal[$x])) $this->xtotal[$x] = [];
			if(! isset($this->ytotal[$y])) $this->ytotal[$y] = [];
			
			$this->agg($value, $this->data[$x][$y], $i, $d);
			$this->agg($value, $this->total, $i, $d);
			$this->agg($value, $this->xtotal[$x], $i, $d);
			$this->agg($value, $this->ytotal[$y], $i, $d);
			$this->agg($value, $this->x->get($x)->data, $i, $d);
			$this->agg($value, $this->y->get($y)->data, $i, $d);
		}
	}
	private  function agg($value, &$data, $index, $val){
		if(isset($data[$index]))
			$data[$index] = $value->agg($data[$index], $val);
		else
			$data[$index] = $val;
	}

	public function getX(){
		return $this->x;
	}
	public function getY(){
		return $this->y;
	}
	public function getValues(){
		return $this->vals;
	}
	public function value($x, $y, $index){
		if(isset($this->data[$x][$y][$index]))
			return $this->data[$x][$y][$index];
		return null;
	}
	public function xtotal($x, $index){
		if(isset($this->xtotal[$x][$index]))
			return $this->xtotal[$x][$index];
		return null;
	}
	public function ytotal($y, $index){
		if(isset($this->ytotal[$y][$index]))
			return $this->ytotal[$y][$index];
		return null;
	}
	public function total($index){
		if(isset($this->total[$index]))
			return $this->total[$index];
		return null;
	}

	public  function toHtml(){
		$xlist = $this->getX()->getList(true);
		$ylist = $this->getY()->getList(true);
		$vlist = $this->getValues();
		$vcount = count($vlist);
		$colspan = $vcount == 1 ? '' : ' colspan="'.$vcount.'" ';

		$html = '<table class="report">';
		$html .=  '<tr><th></th>';
		foreach($xlist as $x)
			$html .= '<th '.$colspan.'>'.$x->name.'</th>';
		$html .= '<th '.$colspan.'>Итого</th>';
		$html .= '</tr>';
		if($vcount > 1){
			$html .=  '<tr><th></th>';
			for($i = 0; $i < count($xlist)+1; $i++){
				foreach($vlist as $v){
					$html .=  '<th>'.$v->name.'</th>';
				}
			}
			$html .= '</tr>';
		}
		foreach($ylist as $y){
			$html .= '<tr>';
			$html .= '<th class="left">'.$y->name.'</th>';
			foreach($xlist as $x){
				for($i = 0; $i < $vcount; $i++) { 
					$v = $this->value($x->key, $y->key, $i);
					if($v === null) $v = '-';
					$html .= '<td>'.$v.'</td>';	
				}
			}
			for($i = 0; $i < $vcount; $i++){
				$v = $this->ytotal($y->key, $i);
				if($v === null) $v = '-';
				$html .= '<td>'.$v.'</td>';
			}
			$html .= '</tr>';
		}
		$html .= '<tr><th class="left">Итого</th>';
		foreach($xlist as $x)
			for($i = 0; $i < $vcount; $i++){
				$v = $this->xtotal($x->key, $i);
				if($v === null) $v = '-';
				$html .= '<td>'.$v.'</td>';
			}
		for($i = 0; $i < $vcount; $i++){
				$v = $this->total($i);
				if($v === null) $v = '-';
				$html .= '<td>'.$v.'</td>';
			}
		$html .= '</tr>';
		$html .= '</table>';
		$html .= '<style>
		body{
			font-family:sans-serif;
			font-size:14px;
		}
		table.report{
			border-spacing: 0;
    		border-collapse: collapse;
    		vertical-align: middle;
    		border-bottom: 1px solid #ccc;
		}
		table.report td, table.report th{
			border-top: 1px solid #ccc;
			text-align:center;
			padding: 5px 10px;
		}
		table.report th{
			font-weight:normal;
			qbackground-color:#eee;
		}
		table.report td.left, 
		table.report th.left{
			text-align:left;
		}
		table.report td.right, 
		table.report th.right{
			text-align:right;
		}
		</style>';


		return $html;
	}
}
