<?php
/*
Отели
*/
	
class EtgModel extends Base_Model{
	private $api;

	private function api(){
		if(empty($this->api))
			$this->api = new EtgApi();
		return $this->api;
	}

	// поисковые подсказки
	public function getAutocomplete($data){
		$res = $this->api()->etg('/search/multicomplete/', $data);
		// фильтруем результаты, только РФ
		$regions = [];
		if(! empty($res->regions))
			foreach ($res->regions as $r)
				if($r->country_code == 'RU')
					$regions[] = $r;
		$hotels = [];
		if(! empty($res->hotels)){
			$ids = $this->ids($res->hotels);
			// оставляем только те отели которые в базе (только РФ)
			$ids = $this->getExistsHotelsIds($ids);
			foreach ($res->hotels as $h)
				if(in_array($h->id, $ids))
					$hotels[] = $h;
		}
		return (object)['regions' => $regions, 'hotels' => $hotels];
	}

	
	// Поиск отелей в регионе
	public function searchRegion($data){
		$offset = $data->offset;
		$limit = 10;
		unset($data->offset);
		$res = $this->searchRegionWithCache($data, $offset, $limit);

		if(! empty($res->hotels)){

			$next = $offset + $limit;
			$res->next =  $next < $res->total_hotels ? $next : 0;
			// отделяем чась списка
			$hotels = $res->hotels;
			// присоединяем информацию об отелях из базы
			if(! empty($hotels))
				$hotels = $this->joinHotelData($hotels);
			#echo "nonempty!".count($hotels)."<br>";
			$res->hotels = $hotels;
		}
		return $res;
	}
	
	public function getHotelPage($data){
		$list = $this->getHotels([$data->id]);
		if(empty($list)){
			// отель не найден
		}
		$hotel = $list[0];
		$hp = $this->api()->etg('/search/hp/', $data);
		$res = empty($hp->hotels) ?  (object)['rates' => []] : $hp->hotels[0];
		$res->rates = $this->filterRates($res->rates);
		$res->_data = $hotel;
		return $res;
	}

	// оставляем только варианты с оплатой картой (now)
	private function filterRates($rates){
		$list = [];
		foreach ($rates as $r){
			$pts = [];
			foreach($r->payment_options->payment_types as $p)
				if($p->type== "now")
					$pts[] = $p;
			if(! empty($pts)){
				$r->payment_options->payment_types = $pts;
				$list[] = $r;	
			}
		}
		return $list;
	}
	

	private function searchRegionWithCache($data, $offset, $limit){
		$this->clearCache();
		// ищем запрос в кеше
		$req = json_encode($data, JSON_UNESCAPED_UNICODE);
		$id = hash('sha256' , $req);
		$res = $this->getCache($id, $req, $offset, $limit);
		if(! empty($res)) return $res;
		// в кеше нет, запрашиваем сервер
		$res = $this->api()->etg('/search/serp/region/', $data);
		// фильтруем предложения по способу оплаты (только картой)
		$hotels = []; 
		foreach($res->hotels as $h){
			$h->rates = $this->filterRates($h->rates);
			if(! empty($h->rates))
				$hotels[] = $h;
		}
		$res->hotels = $hotels;
		// сохраняем в кеш
		$this->addCache($id, $req, $res);
		// возвращаем часть списка
		$res->hotels = array_slice($res->hotels, $offset, $limit);
		return $res;			
	}


	private function ids($objects){
		$ids = [];
		foreach ($objects as $o) $ids[] = $o->id;
		return $ids;
	}


	/********** дамп отлей в базе **********/

	// возвращает id отелей, которые есть в базе
	private function getExistsHotelsIds($ids){
		$select = "select id from etg_hotel where id in(?)";
		$db = $this->db();
		return $db->fetchCol($db->quoteInto($select, $ids));
	}


	// получить данные отелей из дампа
	private function getHotels($ids){
		$select = "select data  from etg_hotel where id in(?)";

		$db = $this->db();
		$select = $db->quoteInto($select, $ids);
		#echo "\n$select\n";
		$rows =  $db->fetchCol($select);
		$list = [];
		foreach ($rows as $r){
			$o = json_decode($r);
			if(! is_object($o))
				continue;
			$list[]  = $o;
		}
		return $list;
	}
	// присоединить информацию об отелях из базы
	private function joinHotelData($hotels){
		$ids = $this->ids($hotels);
		$list = $this->getHotels($ids);
		$map = [];
		foreach ($list as $o)
			$map[$o->id] = $o;
		$result = [];
		foreach($hotels as $h)
			if(isset($map[$h->id])){
				$h->_data = $map[$h->id];
				$result[] = $h;
			}
		return $result;
	}


	/********** кеширование результатов поиска по регионам **********/

	private $cacheTimeout = 60*60;

	private function addCache($id, $req, $res){
		$hotels = $res->hotels;
		unset($res->hotels);
		$this->replace('etg_search_cache', [
			'id' => $id, 
			'req' => $req, 
			'res' =>  json_encode($res, JSON_UNESCAPED_UNICODE),
			'tm' => time()
		]);
		$pos = 0;
		foreach ($hotels as $h)
			$this->replace('etg_search_cache_item', [
				'id' => $id, 
				'pos' => $pos++,  
				'res'=>json_encode($h, JSON_UNESCAPED_UNICODE)
			]);
		$res->hotels = $hotels;
	}

	private function getCache($id, $req, $offset, $limit){
		$r = $this->db()->select()
			->from('etg_search_cache', ['res'])
			->where('id=?', $id)
			->where('req=?', $req)
			->query()
			->fetchColumn();
		if($r === false) return null;
		$r = json_decode($r);
		$r->cached = true;
		$r->hotels = [];
		$last = $offset + $limit - 1;
		$select = "select res,  pos from etg_search_cache_item ".
			"where id='$id' and pos between $offset and $last ".
			"order by pos";
		$list = $this->db()->fetchCol($select);
		foreach ($list as $l){
			$o =  json_decode($l);
			if(empty($o))
				throw new Exception("Can't read cache<br>$select<hr>$l<hr>", 1);
			$r->hotels[] = $o;
		}
		return $r;
	}

	private function clearCache(){
		$tm = time() - $this->cacheTimeout;
		$this->db()->delete('etg_search_cache', "tm < $tm");
	}

	private function replace($table, $data){
		$db = $this->db();
		$keys = [];
		$vals = [];
		foreach($data as $k => $v){
			$keys[] = $k;
			$vals[] = $v === null ? 'null' : $db->quote($v);
		}
		$sql = "replace into $table(".implode(',', $keys).')values('.implode(',', $vals).')';
		$db->query($sql);
	}
	
}
/*
CREATE TABLE `etg_load` (
  `task` varchar(64) NOT NULL,
  `status` enum('progress','complete','error') NOT NULL,
  `stime` datetime NOT NULL,
  `etime` datetime DEFAULT NULL,
  `debug` text,
  PRIMARY KEY (`task`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `etg_hotel` (
  `id` varchar(256) NOT NULL,
  `data` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE `etg_search_cache` (
  `id` char(64) NOT NULL,
  `req` text NOT NULL,
  `res` text NOT NULL,
  `tm` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

 CREATE TABLE `etg_search_cache_item` (
  `id` char(64) NOT NULL,
  `pos` int(11) NOT NULL,
  `res` longtext NOT NULL,
  PRIMARY KEY (`id`,`pos`),
  CONSTRAINT `etg_search_cache_item_ibfk_1` FOREIGN KEY (`id`) REFERENCES `etg_search_cache` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 ;




CREATE TABLE `etg_booking` (
  `id` int(11) NOT NULL,
  `token` char(32) NOT NULL,
  `ctime` datetime NOT NULL,
  `mtime` datetime DEFAULT NULL,
  `status` enum('card','start','process','complete','error','canceled') NOT NULL,
  `message` varchar(64) DEFAULT NULL,
  `status_card` varchar(64) DEFAULT NULL,
  `status_finish` varchar(64) DEFAULT NULL,
  `status_process` varchar(64) DEFAULT NULL,
  `book` text NOT NULL,
  `info` text NOT NULL,
  `card` text,
  `res` text,
  `debug` text,
  PRIMARY KEY (`token`),
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;



*/
