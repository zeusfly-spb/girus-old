<?php
/*
Разделы CMS
*/
	
class SectionModel extends Base_SimpleModel{

	public function __construct(){
		$this->table = 'section';
		$this->sort = 'id asc';
	}

	protected function prepareObject($obj){
		ML::prepareField($obj, 'name');
		return $obj;
	}
	
	protected function prepareData($vals){
		$data = [];
		if(! empty($vals['name'])){
			$data['name'] = $vals['name'];
			$name = json_decode($vals['name']);
			$data['name_ru'] = $name->ru; 
		}
		return $data;
	}

	public function getSiteList(){
		return $this->getlist((object)['site'=>true]); 
	}
	

	protected function _select($select, $opt){
		parent::_select($select, $opt);
		if(! empty($opt->site)){
			$subselect = $this->db()
				->select()
				->from('cms',['section'=>'cms.section', 'count' => 'count(*)'])
				->where('status=?', CmsModel::PUBLIC)
				->group('section');
			$select->join(
				['c' => $subselect],
				'section.id=c.section',
        		['count'=>'c.count']
			);
		}
	}
	

}
