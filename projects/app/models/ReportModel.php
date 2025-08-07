<?php

class ReportModel extends Base_Model{



	public static function getSaleReportConfig($isAdmin = false){
		L('my-report');
		$res = (object)[
			'report' => [
				'booked' => L('my-report-report-booked'),
				'completed' =>  L('my-report-report-completed'),
				'canceled' =>  L('my-report-report-canceled'),
			],
			'group' => [
				'date' =>  L('my-report-group-date'),
				'service_type' =>  L('my-report-group-servicetype'),
				'service' =>  L('my-report-group-service'),
			]
		];
		if($isAdmin)
			$res->group['seller'] = 'Поставщик';
		return $res;
	}




	public function getSaleReport($vals,  $isAdmin = false){
		$dt = $this->datetime();
		$vals->start_date = $dt->date_ui2db($vals->sdate);
		$vals->end_date = $dt->date_ui2db($vals->edate);
		return $this->_getSaleReport($vals,  $isAdmin);
	}


	public function _getSaleReport($vals,  $isAdmin){
		$dt = $this->datetime();
		$vals->start_date = $dt->date_ui2db($vals->sdate);
		$vals->end_date = $dt->date_ui2db($vals->edate);

		$time = [
			'booked'=>'ctime',
			'completed'=>'ptime',
			'canceled'=>'xtime',
		];
		$time = $time[$vals->report];
		$cols = ['count'=>'count(*)', 'cost'=>'sum(cost)', 'qty'=>'sum(qty)'];
		


		$select = $this->db()
			->select()
			->from('ord', ['count'=>'count(*)', 'cost'=>'sum(cost)', 'qty'=>'sum(qty)'])
			->group('gkey');
		switch($vals->group){
			case 'service_type': 
				$select->columns(['gkey' => 'service_type'])->order('gkey asc');
				break;
			case 'date': 
				$select->columns(['gkey' => 'date('.$time.')'])->order('gkey asc');
				break;
			case 'service': 
				$select->columns([
					'gkey' => 'service',
					'service_type' => 'service_type',
					'service_info' => 'service_info'
				])->order(['service_type asc', 'gkey asc']);
				break;
		}
		$select->where($time.'>= ?', $vals->start_date.' 00:00:00');
		$select->where($time.'<= ?', $vals->end_date.' 23:59:59');
		if(! empty($vals->seller))
			$select->where('seller=?', $vals->seller);
		switch($vals->report){
			case 'booked':
			case 'completed':
				$select->where('status=?', $vals->report);
				break;
			case 'canceled':
				$select->where("status in('canceling', 'canceled')");
				break;
		}
		$list = $select->query()->fetchAll(Zend_Db::FETCH_OBJ);
		$dt = $this->datetime();
		
		$types = [];
		foreach(ServiceModel::getTypes() as $type => $names)
			$types[$type] =  L('my-services-type-'.$type);

		$total = (object)['count'=>0, 'cost'=> 0, 'qty'=>0, 'name'=>'Итого', 'total'=>true];	
		foreach($list as $l){
			switch($vals->group){
				case 'date': 
					$l->name = $dt->date_db2ui($l->gkey);
					break;
				case 'service_type': 
					$l->name = $types[$l->gkey];
					break;
				case 'service': 
					$info = json_decode($l->service_info);
					unset($l->service_info);
					$l->name = $types[$l->service_type].'№'.$l->gkey.': '.$info->text;
					break;
			}
			$l->total = false;
			$total->count += $l->count;
			$total->cost += $l->cost;
			$total->qty += $l->qty;
		}
		$list[] = $total;

		$conf = $this->getSaleReportConfig($isAdmin);

		$info = (object)[];
		$info->report = $conf->report[$vals->report];
		$info->group = $conf->group[$vals->group];		
		$timing = [
			'booked'=> L('my-report-time-booked'),
			'completed'=> L('my-report-time-completed'),
			'canceled'=>L('my-report-time-canceled'),
		];
		$info->timing = $timing[$vals->report];
		$sdate = $dt->date_db2ui($vals->start_date);
		$edate = $dt->date_db2ui($vals->end_date);
		$info->period = $sdate.' 00:00:00 - '.$edate.' 23:59:59';
		$info->service_type = $vals->service_type ? 
			ServiceModel::getTypeName($vals->service_type) : L('my-report-servicetype-all');
		$info->created = date("d.m.Y H:i:s");

		if($isAdmin){
			$info->seller = 'все поставщики';
			if($vals->seller){
				$seller = $this->model()->user()->getSeller($vals->seller);
				$info->seller = $seller->orgname;
			}
		}



		return (object)[
			'info' => $info,
			'data' => $list
		];
	}


}