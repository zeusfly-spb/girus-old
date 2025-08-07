<?php
/**
* Базовый класс модели
*/

abstract class Base_Model{


	protected function config(){
		return Zend_Registry::get('config');
	}

    /**
     * @return Model
     * @throws Zend_Exception
     */
	protected function model(){
		return Zend_Registry::get('model');
	}

	protected function db(): Zend_Db_Adapter_Pdo_Mysql {
		return Zend_Registry::get('db');
	}


	private $datetime;
	protected function datetime(){
		if(! $this->datetime)
			$this->datetime = new Base_Datetime();
		return $this->datetime;
	}

	protected function expr($str){
		return new Zend_Db_Expr($str);
	}

	protected function now(){
		return $this->expr('NOW()');
	}

	public function isDuplicateKey($ex, $key = null){
		$msg = $ex->getMessage();
		$rex = ($key == null) ? "/Duplicate entry /" : "/Duplicate entry '.*' for key '$key'/";
		return preg_match($rex, $msg);
	}

	public function isDuplicatePrimaryKey($ex){
		return $this->isDuplicateKey($ex, 'PRIMARY');
	}

	public function processDuplicateKey($ex, $message){
		if($this->isDuplicateKey($ex))
			throw new Base_ModelException($message);
		else
			throw $ex;
	}




	protected function rollback($db, $ex = null){
		try{
			$db->rollBack();
		}catch(Exception $ignore){
		}
		if($ex != null)
			throw $ex;
	}


    /**
     * Массив полей для конвертации в json и обратно.
     * ['db_field_name' => 'key'] создаст объект {'key': 'db_field_value'}
     */
    protected $toJson = null;
    private function jsonFieldsToObj($obj) {
        if ($this->toJson) {
            foreach ($this->toJson as $field => $key) {
                $val = $obj->$field;
                if ($val[0] != '{') {
                    $obj->$field = (object)[$key => $val];
                } else {
                    $obj->$field = json_decode($val);
                }
            }
        }
        return $obj;
    }

    protected function dataToJsonFields($data) {
        if ($this->toJson) {
            foreach (array_keys($this->toJson) as $field) {
                $data[$field] = [];
                foreach (TextModel::$LANG as $lang) {
                    $name = "{$field}_{$lang}";
                    if (isset($data[$name]))
                        $data[$field][$lang] = $data[$name];
                }
            }
        }
        return $data;
    }

    protected function prepare($arg){
		if($arg === null || $arg === false)
			return null;
		if(is_array($arg)){
			foreach($arg as $val)
				$this->prepare($val);
		}else{
			$this->prepareObject($this->jsonFieldsToObj($arg));
		}
		return $arg;
	}
	protected function prepareObject($obj){
		return $obj;
	}


	protected function json($data){
		return json_encode($data, JSON_UNESCAPED_UNICODE);
	}

	public static function clearKeywords($str){
		$str = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $str);
		$str = preg_replace('/^ | $/u', '', $str);
		return $str;
	}

}
