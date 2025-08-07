<?php
/**
* Базовый класс модели
*/

abstract class Base_SimpleModel extends Base_Model{

	protected $table;
	protected $limit = 1000;
	protected $sort = 'name asc';



	protected function prepareObject($obj){
		return $obj;
	}
	protected function prepareData($data){
		return $data;
	}


	public function get($id){
		$obj = $this->db()
			->select()
			->from($this->table)
			->where('id=?', $id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		return $this->prepare($obj);
	}

	public function getArray(array $ids){
		return $this->getList((object)['id'=> $ids]);
	}
	public function getNameMap($opt = null){
		$list = $this->getList($opt);
		$map = [];
		foreach($list as $l)
			if(! empty($l->_name) && is_object($l->_name))
				$map[$l->id] = $l->_name->default;
			else
				$map[$l->id] = $l->name;
		return $map;
	}

	public function getListMultilang($opt = null) {
	    return $this->getList($opt, $lang = TextModel::ALL_LANG);
    }


    public function getSelect($opt = null){
    	$select = $this->db()->select()->from($this->table);
		$this->_select($select, $opt);
		return $select;
    }

	public function getList($opt = null, $lang = null){
		$select = $this->getSelect($opt);
		$sort = empty($opt->sort) ? $this->sort : $opt->sort;
		$limit = empty($opt->limit) ? $this->limit : $opt->limit;
		$offset = empty($opt->offset) ? 0 : $opt->offset;
		$select->order($sort)->limit($limit, $offset);



		$list = $select->query()->fetchAll(Zend_Db::FETCH_OBJ);
		$list = $this->prepare($list);

        if ($lang != TextModel::ALL_LANG && $this->toJson != null) {
            // преобразуем переводы к одному языку
            $list = $this->extractLang($list, $lang ?: TextModel::DEFAULT_LANG);
        }

		return $list;
	}

	public function getCount($opt = null){
		$select = $this->getSelect($opt);
		$select->reset(Zend_Db_Select::COLUMNS)->columns(['count'=>'count(*)']);
		//echo "<pre>$select\n</pre>"; die();
		$res = $select->query()->fetch(Zend_Db::FETCH_OBJ);
		return $res->count;
	}



	protected $whereFields = ['id', 'category_type'];

	protected function _select($select, $opt){
		$this->_where($select, $opt, $this->table, $this->whereFields);
	}

	protected function _where($select, $opt, $table, $fields){
		foreach($fields as $field)
			if(isset($opt->$field)){
				$val = $opt->$field;
				$op = is_array($val) ? ' in (?)' : ' = ?';
				$select->where($table.'.'.$field.$op, $val);
			}

	}


	public function add($data){
		$data = $this->prepareData($data);
		$data['id'] = $this->model()->id()->nextval($this->table);
		try{
			$this->db()->insert($this->table,$data);
		}catch(Exception $ex){
			$this->processDuplicateKey($ex, "Название уже есть в списке");
		}
		return $data['id'];
	}

	public function set($id, $data){
		$db = $this->db();
		try{
			$db->update($this->table,  $this->prepareData($data), $db->quoteInto('id=?', $id));
		}catch(Exception $ex){
			$this->processDuplicateKey($ex, "Название уже есть в списке");
		}

	}

	public function drop($id){
		$db = $this->db();
		$db->delete($this->table, $db->quoteInto('id=?', $id));
	}

    protected function getLangUniqField() {
	    $res = [];
	    foreach ($this->toJson as $field => $key) {
	        $res[] = "{$field}_{$key}";
        }
	    return implode('_', $res);
    }

    private function extractLang($list, $lang) {
	    $toJson = $this->toJson;
        return array_map(function($l) use ($lang, $toJson) {
            foreach (array_keys($toJson) as $field) {
                $l->$field = $l->$field->$lang;
            }
            return $l;
        }, $list);
    }

}
