<?php
/*
Промо-коды


+ скидки - фиксированная сумма или процент от общей суммы
+ период действия или "бессрочно"
+ туры, экскурсии, туры + экскурсии
+ одноразоваый/многоразовый
+ сколько раз использован
два поля с количеством - сколько можно юзать и сколько использвоан
и чек констрейнт с проверкой исключения

drop table getinruss.promo;
drop table getinruss2.promo;

create table getinruss2.promo(
 id varchar(64) not null,
 status enum('active','lock') not null,
 percent boolean not null,
 value integer not null,
 expired datetime default null,
 service_type set('tour','excursion') not null,
 count bigint unsigned not null,
 used bigint unsigned not null default 0,
 ctime datetime not null default now(),
 mtime datetime not null default now(),
 constraint promo_use check(used <= count),
 primary key(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




*/

class PromoModel extends Base_SimpleModel{
	const ACTIVE = 'active';
	const LOCK = 'lock';
	static $STATUS = [
		'active' => 'Активен',
		'lock' => 'Заблокирован'
	];

	static $SERVICE = [
		'tour'=>'Туры',
		'excursion'=>'Экскурсии',
		'tour,excursion'=>'Туры и экскурсии',
	];

	public function __construct(){
		$this->table = 'promo';
		$this->sort = 'ctime desc';
		$this->whereFields = ['status', 'service_type'];
	}


	public function _get($db, $id){
		$obj = $db->select()
			->forUpdate()
			->from('promo')
			->where('id=?', $id)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		return $this->prepare($obj);
	}
	
	public function setUsed($db, $id){
		return $db->update(
			'promo', 
			['used'=>$this->expr('used + 1')],
			$db->quoteInto('id = ?', $id)
		);

	}
	protected function prepareObject($obj){
		$dt = $this->datetime();
		$obj->_ctime = $dt->db2ui($obj->ctime);
		$obj->_mtime = $dt->db2ui($obj->mtime);

		$obj->_status = self::$STATUS[$obj->status];
		$obj->_service_type = self::$SERVICE[$obj->service_type];
		$obj->_unit = $obj->percent ? '%' : '₽';
		$obj->_value = $obj->value;
		if($obj->percent)
			$obj->_value = $obj->value/1000;
		$obj->value.($obj->percent ? ' %' : ' ₽');

		$obj->_count = 'неограничено';
		$obj->_is_limit = false;
		if($obj->count != self::UNLIMITED){
			$obj->_count = $obj->count;
			$obj->_is_limit = ($obj->used >= $obj->count);
		}


		$obj->_expired = 'бессрочно';
		$obj->_is_expired = false;
		if(!empty($obj->expired)){
			$obj->_expired =$dt->date_db2ui($obj->expired);
			$obj->_is_expired = $dt->db2unix($obj->expired) < time();
		}

		$obj->_available = (
			$obj->status == self::ACTIVE && 
			$obj->used < $obj->count && 
			! ($obj->_is_expired ||$obj->_is_limit)
		);
		return $obj;
	}

	const UNLIMITED = '1000000000';
	protected function prepareData($vals){
		$vals['percent'] = $vals['percent'] ? 1 : 0;
		$value = $vals['value'];
		if($vals['percent']){
			$value = intval($value * 1000);
			if($value >= 100 * 1000)
				throw new Base_ModelException("Скидка не может быть >= 100% ");
		}else{
			$value = intval($value);
		}
		if($value < 1)
			throw new Base_ModelException("Скидка не может быть нулевой");
		$vals['value'] = $value;

		if(empty($vals['count']))
				$vals['count'] = self::UNLIMITED;
		if(empty($vals['expired']))
			$vals['expired'] = null;
		else
			$vals['expired'] = $this->datetime()->date_ui2db($vals['expired']);
		return $vals;
	}
	public function add($vals){
		try{
			$this->db()->insert('promo', $this->prepareData($vals));
		}catch(Exception $ex){
			$this->processDuplicateKey($ex, "Код уже есть в списке");
		}
	}

}