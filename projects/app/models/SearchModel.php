<?php
/*
Поиск услуг на сайте
*/
class SearchModel extends Base_Model{

	private function getTransferNames(){
		$names = [];
		foreach (TourModel::getTransferTypes() as $key => $val)
			$names[$key] = "$val";
		return $names;
	}





	/*
	Эквивалент старого метода ServiceModel->getSaleList
	Но рабтает на движке сфинкса.
	*/

	public function getSaleList($opt){
//	    $opt->limit = 100;
		$sr = $this->model()->sphinx()->searchServices($opt);
		$result  = (object)[
			'list' => [],
			'total' => $sr->total,
			'facet' => $sr->facet,
			'sql'=>$sr->sql
		];
		if(! empty($sr->list)){
			/// список найденного
			$idx = [];
			foreach($sr->list as $l)
				$idx[$l->service] = $l;
			// извлекаем из базы, с перепроверкой статуса по базе
			$model = $this->model()->tour();
			$opt = (object)[];
			$opt->id = array_keys($idx);
			$opt->status = ServiceModel::ACTIVE;
			$db_list = $model->getList($opt);
			$model->joinKeys($db_list, true);
            foreach($db_list as $l)
                $idx_db[$l->id] = $l;
			// подцепляем информацию из поиска
            $r_list = [];
            foreach($idx as $id => $l) {
                if (isset($idx_db[$id])) {
                    $l_db = $idx_db[$id];
                    $l_db->_search = $l;
                    // Берем мин. цену тура из сфинкса, из базы достается устаревшая цена, без учета вариантов тура.
                    $l_db->price = $l->pricemin;
                    $r_list[] = $l_db;
                }
            }
			$result->list = $r_list;
		}
		return $result;
	}






	public function getSaleTargets($opt){
		$sr = $this->model()->sphinx()->searchTargets($opt);
		$result  = (object)[
			'list' => [],
			'total' => $sr->total,
			'sql'=>$sr->sql
		];
		$idx = [];
		foreach($sr->list as $l)
			$idx[$l->target] = $l;
        if ($idx) {
            $opt = (object)['id' => array_keys($idx)];
            $list = $this->model()->target()->getList($opt);
            foreach ($list as $l)
                $l->_search = $idx[$l->id];
            $result->list = $list;
        }
		return $result;
	}
	public function getSaleCollections($opt){
		$sr = $this->model()->sphinx()->searchCollections($opt);
		$result  = (object)[
			'list' => [],
			'total' => $sr->total,
			'sql'=>$sr->sql
		];
		$idx = [];
		foreach($sr->list as $l)
			$idx[$l->collection] = $l;
        if ($idx) {
            $opt = (object)['id' => array_keys($idx), 'top'=>1];
            $list = $this->model()->collection()->getList($opt);
            foreach ($list as $l)
                $l->_search = $idx[$l->id];
            $result->list = $list;
        }
		return $result;
	}


	public function getSaleSitghts($opt){
		$sr = $this->model()->sphinx()->searchSitghts($opt);
		$result  = (object)[
			'list' => [],
			'total' => $sr->total,
			'sql'=>$sr->sql
		];

		$idx = [];
		foreach($sr->list as $l)
			$idx[$l->sight] = $l;


		if(! empty($idx)){
			$opt = (object)['id'=> array_keys($idx)];
			$list = $this->model()->sight()->getList($opt);
			foreach($list as $l)
				$l->_search = $idx[$l->id];

			$result->list = $list;
		}else{
			$result->list = [];
		}
		return $result;
	}




	public function getFiltersState($type, $opt){
		$opt->status = ServiceModel::ACTIVE;
		$opt->type = $type;
		$model = $this->model()->service()->getServiceModel($type);
		$select = $model->getSelect($opt);

		$data = (object)[];


		$isTrip = ServiceModel::isTrip($type);
		$isTour = ServiceModel::isTour($type);
		// всего
		$totals =  ['count'=>'count(*)'];
		if($isTrip){
			$totals['durmin'] = 'min(duration)';
			$totals['durmax'] = 'min(duration)';
		}


		$select->reset(Zend_Db_Select::COLUMNS)->columns($totals);
		$res = $select->query()->fetch(Zend_Db::FETCH_OBJ);
		$data->total = intval($res->count);

		if($data->total){
			if($isTrip){
				$data->durmin = $res->durmin;
				$data->durmax = $res->durmax;
			}


			$db = $this->db();
			$select->reset(Zend_Db_Select::COLUMNS)->columns(['service.id']);

			$sql =  "select min(price) as pricemin, max(price) as pricemax ".
					" from offer where service in ($select)";
			$res = $db->query($sql)->fetch(Zend_Db::FETCH_OBJ);
			$data->pricemin = intval($res->pricemin);
			$data->pricemax = intval($res->pricemax);



			if($isTrip || false){
				$sql = "select distinct category from tour_category where tour in ($select)";
				$data->category = $db->fetchCol($sql);


				if($isTour){
					if(! empty($data->category)){
						$sql = "select distinct tematics from tour_tematics where tour in ($select)";
						$data->tematics = $db->fetchCol($sql);
					}
					$sql = "select distinct collection from tour_collection where tour in ($select)";
					$data->collection = $db->fetchCol($sql);
				}

				$fields = ['tour.partcount', 'tour.difficulty', 'tour.transfer'];
				$select->distinct()->reset(Zend_Db_Select::COLUMNS)->columns($fields);

				$list = $select->query()->fetchAll(Zend_Db::FETCH_OBJ);
				$sum = (object)['partcount' => [], 'transfer' => [], 'difficulty' => []];
				foreach ($list as $l){
					foreach(['partcount', 'difficulty', 'transfer'] as $key){
						$val = $l->$key."";
						if($val != "")
							$sum->$key[$val] = $val;
					}
				}

				$data->partcount = array_values($sum->partcount);
				if($isTour){
					$data->difficulty = array_values($sum->difficulty);
					$data->transfer = array_values($sum->transfer);
				}

			}
		}
		return $data;
	}





	/**
	Получить все справочники названий для отображения всех фильтров
	Статическая информция id+name для отрисовки полей
	Извлекаются все данные спрачоников без проверки по активным услугам

	Пока кеширование синхронизируется со сфинксом, но это неправильно.
	Надо сделать по-другому:
		во все спрачоники добавить mtime
		извлекать max(mtime) по всем спраочникам
		при его измиенении перегружать кеш
		либо при изменении любого справочника сбрасывать кеш
		это сделать можно толко из бота, в онлайне нельзя

	TODO
		- многоязычность
		- жестко закешировать прямо в js файлы
		- сброс кеша по факту изменения базы

	*/

	public function getFiltersDicts($lang = 'ru'){
		$name = "cache_filter_dict_$lang";
		$val = $this->getCachedValue($name) && false;
		if(empty($val)){
			$val = $this->_getFiltersDicts($lang);
			$this->setCachedValue($name, $this->json($val));
			return $val;
		}else{
			return json_decode($val);
		}
	}

	public function _getFiltersDicts($lang='ru'){
		$entities = [
			'town','lang','target', 'transfer', 'partcount', 'acmd',
			'difficulty', 'category', 'tematics', 'collection',
		];
		$dicts = (object)[];
		foreach($entities as $entity){
			if($entity == 'transfer'){
				$names = $this->getTransferNames();
			}else{
				$elist = $this->model()->$entity()->getList();
				$names = [];
				foreach($elist as $l) {
					$names[$l->id . ''] = LF($l, 'name', $lang) . '';
				}

				if($entity == 'acmd'){
					unset($names['5']);
					ksort($names, SORT_NUMERIC);
				}
			}
			$list = [];
			foreach($names as $id => $name)
				$list[] = (object)['id' => $id,'name' => $name];
			$dicts->$entity = $list;
		}
		$quarter = LString::getSeasons();
		$dicts->quarter = [];
		for($i = 1; $i <=4; $i++) {
			$dicts->quarter[] = (object)['id' => $i, 'name' => $quarter[$i - 1]];
		}

		$month = LString::getMonths();
		$dicts->month = [];
		for($i = 1; $i <=12; $i++) {
			$dicts->month[] = (object)['id' => $i, 'name' => $month[$i - 1]];
		}
		return $dicts;
	}
	/**
	Получить список всех ДОСТУПНЫХ значений фильтров для данного типа услуги
	Возвращает все варианты, доступные в активных услугах (поиск по сфинксу).
	Язык здесь не важен, т.к. возвращаются только ключи
	TODO закешировать жестко в js файлах (по типам услуги)
	*/

	public function getFiltersVisible($type, $lang='ru'){
		$name = "cache_filter_$type";
		$val = $this->getCachedValue($name);
		if(empty($val)){
			$val = $this->_getFiltersVisible($type, $lang);
			$this->setCachedValue($name, $this->json($val));
			return $val;
		}else{
			return json_decode($val);
		}
	}

	public function _getFiltersVisible($type, $lang='ru'){
		$opt = (object)[];
		$opt->lang = ML::getServiceLangIds($lang);
		$opt->type = $type;
		$opt->limit = 0;
		$opt->facet = '*';
		$sr = $this->model()->sphinx()->searchServices($opt);
		return $sr->facet;
	}




	private function getCachedValue($name){
		$cache = $this->getConfigValue($name);
		$valid = ! empty($cache) && strcmp($cache->mtime, $this->getReindexTime()) > 0;
		return $valid ? $cache->value : null;
	}

	private function setCachedValue($name, $value){
		$db = $this->db();
		$name = $db->quote($name);
		$value = $db->quote($value);
		$db->query("replace into config(name,value,mtime)values($name,$value,now())");
	}

	private function getReindexTime(){
		$obj = $this->getConfigValue('indexer_complete');
		return empty($obj) ? null : $obj->mtime;
	}

	private function getConfigValue($name){
		return $this->db()
			->select()
			->from('config')
			->where('name = ?', $name)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
	}



	/*
	* Итого
	*/
	public function getTotal(){
		$name = "cache_total";
		$val = $this->getCachedValue($name);
		if(empty($val)){
			$val= $this->model()->sphinx()->searchTotal();
			$this->setCachedValue($name, $this->json($val));
			return $val;
		}else{
			return json_decode($val);
		}
	}


}
