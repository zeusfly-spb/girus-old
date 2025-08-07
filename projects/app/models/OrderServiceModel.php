<?php
/*
Заказ

drop table ord_service;

CREATE TABLE ord_service (
	ord integer primary key,
	ctime datetime not null,
	data text not null,
	FOREIGN KEY (ord) REFERENCES ord(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;





*/

class OrderServiceModel extends Base_SimpleModel{

	public function __construct(){
		$this->table = 'ord_service';
	}

	public function save($order_id, $data){
		$insert = [
			'ord'=>$order_id, 
			'ctime'=> $this->now(), 
			'data'=> json_encode($data, JSON_UNESCAPED_UNICODE)];
		$this->db()->insert($this->table, $insert);
	}

	public function create($s, $o, $lang, $isPartner){
		if(is_object($lang))
			$lang = strtolower($lang->code);

		$isTour = ServiceModel::isTour($s->type);

		$res = (object)[];
		$res->lang = $lang;
		$res->partner = $isPartner;
		$res->service_id = $s->id;	
		$res->offer_id = $o->id;	
		$res->mtime = $s->mtime;
		$res->stop_days = $s->stop_days;
		$res->pay_days = $s->pay_days;

		$res->type =['id'=>$s->type, 'name' => $s->_type];

		$res->terms = empty($s->terms) ? null : json_decode($s->terms);

		foreach(["name", "teaser","info"] as $key){
			$_key = "_$key";
			$res->$key = empty($s->$_key) ? '' : $s->$_key->$lang;
		}

		$res->seller = ["id" => $s->_seller->id, 'name' => $s->_seller->orgname];

		$res->target = ["id" => $s->_target->id, 'name' => $s->_target->_name->$lang];
		$res->town = ["id" => $s->_town->id, 'name' => $s->_town->_name->$lang];

		
		$unit = $isTour ? 'number-night' : 'number-min';
		$res->duration = [
			'value' => $s->duration, 
			'text' => LNumber::talk($s->duration, $unit, $lang)
		]; 

		if(! empty($s->partcount)){
			$v = $this->model()->partcount()->get($s->partcount);
			if(! empty($v))
				$res->partcount = ['id' => $v->id, 'name' => $v->_name->$lang];
		}
		if(! empty($s->difficulty)){
			$v = $this->model()->partcount()->get($s->difficulty);
			if(! empty($v))
				$res->difficulty = ['id' => $v->id, 'name' => $v->_name->$lang];
		}
		
		$res->transfer = (object)['id' => $s->transfer, 'name'=>''];

		$tid = $s->transfer == TourModel::TRANSFER_SELF ? 'tour-transfer-self': 'tour-transfer-included';
		$tval = $this->db()
			->select()
			->from('txt')
			->where('lang = ?', $lang)
			->where('id=?', $tid)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		if(! empty($tval))
			$res->transfer->name  = $tval->txt;

		$res->categories = [];
		if(! empty($s->categories)){
			$ids = json_decode($s->categories);
			if(! empty($ids)){
				$list = $this->db()->select()
					->from('category')
					->where('service_type=?', $s->type)
					->where('id in (?)', $ids)
					->query()
					->fetchAll(Zend_Db::FETCH_OBJ);
				foreach($list  as $l){
					$names = json_decode($l->name);
					$res->categories[] = ['id' => $l->id, 'name' => $names->$lang];
				}
			}
		}

		$res->tematics = [];
		if(! empty($s->tematics)){
			$ct = json_decode($s->tematics);
			if(! empty($ct)){
				$ids = [];
				foreach($ct as $id){
					$id = explode('_', $id);
					$ids[] = $id[1];
				}
				$list = $this->db()->select()
					->from('tematics')
					->where('service_type=?', $s->type)
					->where('id in (?)', $ids)
					->query()
					->fetchAll(Zend_Db::FETCH_OBJ);
				foreach($list as $l){
					$names = json_decode($l->name);
					$res->tematics[] = ['id' => $l->id, 'name' => $names->$lang];
				}
			}
		}
			
		foreach(['sights', 'targets',  'collections'] as $key){
			$res->$key = [];
			$_key = "_$key";
			if(! empty($s->$_key))
				foreach($s->$_key as $v)
					$res->sights[] = ['id' => $v->id, 'name' => $v->_name->$lang];
		}
		$res->program = [];
		if(! empty($s->_program))
			foreach($s->_program as $p)
				$res->program[] = [
					'title' => $p->title->$lang,
					'text' => $p->text->$lang,
				];

		$lang_name = $lang;
		foreach($s->_langs as $l)
			if(strtolower($l->code) == $lang){
				$lang_name = $l->_name->$lang;
				break;
			}
		$res->lang = ['id'=>$lang, 'name' => $lang_name];

		if($isTour){
			$hotel = null;
			foreach($s->_hotels as $h)
				if($h->id == $o->hotel){
					$hotel = $h;
					break;
				}	 
			if($hotel){
				$h = (object)[];
				$h->id = $hotel->id;
				$h->name = $hotel->_name->$lang;
				$h->star = '';
				$h->food = '';
				if(! empty($hotel->_star) && ! empty($hotel->_star->_name->$lang))
					$h->star = $hotel->_star->_name->$lang;
				if(! empty($hotel->_food) && ! empty($hotel->_food->_name->$lang))
					$h->food = $hotel->_food->_name->$lang;
				$res->hotel = $h;
			}
		}else{
			if(! empty($s->_food))
				$res->food = ["id" => $s->_food->id, 'name' => $s->_food->_name->$lang];
			if(! empty($s->timetable))
				$res->timetable = json_decode($s->timetable);
		}

		$res->prices = json_decode($isPartner ? $o->prices_partner :  $o->prices); 

		return $res;

	}

	


}
