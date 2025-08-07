<?php

/**
* Счетчики
CREATE TABLE `id` (
 `name` varchar(64) NOT NULL,
 `value` bigint(20) NOT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

insert into id values('event', 1);
insert into id values('person', 1);
insert into id values('partner', 1);
insert into id values('place', 1);
insert into id values('media', 1);

insert into id values('admin', 1);
insert into id values('user', 1);
insert into id values('email', 1);
insert into id values('token', 1);


insert into id values('lecture', 1);


*/
class IdModel extends Base_Model{

	public function nextval($name, $db = null){
		if($db)
			return $this->_nextval($db, $name);

		$db = $this->db();
		$db->beginTransaction();
		try{
			$id = $this->_nextval($db, $name);
			$db->commit();
			return $id;
		}catch(Exception $ex){
			$this->rollback($db, $ex);
		}		
	}

    /**
     * Повысим значение последнего идентификатора на $up_on записей, для массовой вставки
     * @param $db
     * @param string $name
     * @param int $up_on
     * @return int|null
     * @throws Zend_Exception
     */
    public function upToVal($db, string $name, int $up_on): ?int
    {
        try{
            return $this->_upToVal($db, $name, $up_on);
        }catch(Exception $ex){
            Zend_Registry::get('logger')
                ->debug(
                    'updating id',
                    ['code' => $ex->getCode(), 'message' => $ex->getMessage()]
                );
        }
        return null;
    }

    /**
     * Получим последний идентификатор записи
     * @param $db
     * @param string $name
     * @return mixed
     */
    public function getLastId( $db, string $name ): mixed
    {
        return $db->select()
            ->from('id',['value'])
            ->where('name=?', $name)
            ->query()
            ->fetchColumn();
    }

    /**
     * @throws Exception
     */
    private function _nextval($db, $name){
        return $this->_upToVal($db, $name, 1);
	}

    /**
     * Текущее значение поднимаем на указанное кол-во пунктов
     * @param $db
     * @param string $name
     * @param int $value
     * @return int
     * @throws Exception
     */
    private function _upToVal(
        $db,
        string $name,
        int $value
    ): int {
        $r = $db->update(
            'id',
            ['value' => new Zend_Db_Expr("value + $value")],
            $db->quoteInto('name = ?', $name)
        );
        if($r != 1)
            throw new Exception("Sequence '$name' not found");
        $id = $db->select()
            ->from('id',['value'])
            ->where('name=?', $name)
            ->query()
            ->fetchColumn();
        return $id;
    }
}
