<?php
/*
Достопримечательности

drop table sight;

CREATE TABLE `sight` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  `img` varchar(16) DEFAULT NULL,
  `info` text NOT NULL,
  `geo` varchar(32) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

insert into id values('sight', 0);

*/

class SightModel extends Base_SimpleModel{

    const IMAGE_SIZE = ['default,admin_sight' => [50, 50]]; // routing => [width, height]

	public function __construct(){
		$this->table       = 'sight';
		$this->whereFields = ['id']; // , 'top' ???
		$this->sort = 'name_ru asc';
	}

	protected function prepareObject($obj){
		ML::prepareFields($obj, ['name', 'info']);
		$media      = $this->model()->media();
        $obj->_img  = $obj->img ?  $media->getInfo($obj->img)->url : null;
		$obj->_rimg = $obj->img ? $media->getResizedInfoUrl($obj->img, self::IMAGE_SIZE) : null;
		return $obj;
	}
	
	protected function prepareData($vals){
		$data = [];
		if(! empty($vals['name'])){
			$data['name'] = $vals['name'];
			$name = json_decode($vals['name']);
			$data['name_ru'] = $name->ru; 
		}
		if(! empty($vals['img']))
			$data['img'] = $vals['img'];
		if(! empty($vals['info']))
			$data['info'] = $vals['info'];
		if(! empty($vals['geo']))
			$data['geo'] = $vals['geo'];
        return $data;
	}




	public function getSiteList($opt = null){
		if(empty($opt)) 
			$opt = (object)[];
		if(empty($opt->sale)) 
			$opt->sale = (object)[];
		$opt->top = true;
		if(empty($opt->sort))
			$opt->sort = 'tour_count desc';
		return $this->getList($opt);
	}

	protected function _select($select, $opt){
		parent::_select($select, $opt);
		if(! empty($opt->sale)){
			$subselect = $this->model()->tour()->activeServiceSubquery()
				->join('tour_sight', 'tour_sight.tour=service.id', ['sight'=>'sight', 'tour_count' => 'count(*)'])
				->group('sight');
			if(! empty($opt->sale->type))
				$subselect->where('service.type=?', $opt->sale->type);
			$select->join(['s'=>$subselect], 's.sight = sight.id', ['tour_count']);
		}
	}

    public function set($id, $data) {
	    parent::set($id, $data);
        $this->model()->media()->setType($data['img'], MediaModel::TYPE_SIGHT);
    }

}
