<?php
/*
Сео-страницы поиска


4. Автоматическая подстановка года в title и description"



ыущ


	type
	link


	title
	description
	h1
	text
	post text

	PK(type,link)


CREATE TABLE seosearch (
 id integer PRIMARY KEY,
 type enum('tour','excursion') NOT NULL,
 link varchar(256) NOT NULL,
 filter varchar(512) NOT NULL,
 title text not null,
 description  text not null,
 header text not null,
 text1 text not null,
 text2 text not null,
 UNIQUE(type, filter),
 UNIQUE(type, link)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

insert into id(name, value)values('seosearch', 1)

*/
	
class SeoSearchModel extends Base_SimpleModel{

	private $path;
	private $data;

	public function __construct(){

		$this->table = 'seosearch';
		$this->whereFields = ['id', 'type'];
		$this->sort = ['type','link'];


	}

	public function getByLink($type, $link){
		$obj = $this->db()
			->select()
			->from('seosearch')
			->where('type=?', $type)
			->where('link=?', $link)
			->query()
			->fetch(Zend_Db::FETCH_OBJ);
		return $this->prepare($obj);
	}

	protected function prepareObject($obj){
		if($obj == null) return null;
		ML::prepareFields($obj, ['title', 'description', 'header', 'text1', 'text2']);
		$obj->_filter = json_decode($obj->filter);
		return $obj;
	}


	public function add($data){
		$data = $this->prepareData($data);
		$data['id'] = $this->model()->id()->nextval($this->table);
		try{
			$this->db()->insert($this->table,$data);
		}catch(Exception $ex){
			$this->processModelException($ex);
		}
		return $data['id'];
	}
	
	public function set($id, $data){
		$db = $this->db();
		try{
			$db->update($this->table,  $this->prepareData($data), $db->quoteInto('id=?', $id));
		}catch(Exception $ex){
			$this->processModelException($ex);
		}
	
	}
	private function processModelException(Exception $ex){
		if($this->isDuplicateKey($ex, 'type'))
			throw new Base_ModelException('Фильтры поиска уже установлены для другой ссылки');
		if($this->isDuplicateKey($ex, 'type_2'))
			throw new Base_ModelException('Ссылка должна быть уникальной');
		throw $ex;
	}
}
