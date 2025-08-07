<?php
/**
* Подписка
*/
class SubscribeModel extends Base_Model{

	public function add($email, $name){
		$db = $this->db();
		try{
			$db->insert('subscribe', [
				'email'=> $email,
				'name'=> $name,
				'ctime' => $this->now(),
			]);
		}catch(Exception $ex){
			if(! $this->isDuplicatePrimaryKey($ex))
				throw $ex;
		}
	}

	public function getList(){
		$list = $this->db()
			->select()
			->from('subscribe')
			->order('ctime asc')
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		$dt = $this->datetime();
		foreach($list as $l)
			$l->_ctime = $dt->db2ui($l->ctime);
		return $list;
	}

}
