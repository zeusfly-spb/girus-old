<?php
/*
Направления

drop table target;
CREATE TABLE `target` (
  `id` int(11) NOT NULL,
  `name` varchar(256) NOT NULL,
  `img` varchar(16) DEFAULT NULL,
  `top` boolean NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8

insert into id values('target', 0);

*/

class TargetModel extends Base_SimpleModel{

    const IMAGE_SIZE = ['default,targets' => [370, 620]]; // routing => [width, height]

	public function __construct(){
		$this->table       = 'target';
		$this->whereFields = ['id', 'top', 'region'];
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
		if(isset($vals['top']))
			$data['top'] = $vals['top'] ? 1 : 0;
		if(! empty($vals['link']))
			$data['link'] = Base_Translit::seolink($vals['link']);
		if(! empty($vals['name'])){
			$data['name'] = $vals['name'];
			$name = json_decode($vals['name']);
			$data['name_ru'] = $name->ru;
		}
		foreach (['img', 'name_prep', 'name_acc', 'info', 'region'] as $cf) {
			if (!empty($vals[$cf])) {
				$data[$cf] = $vals[$cf];
			}
		}
        return $data;
	}




	public function getSiteList($opt = null){
		if(empty($opt))
			$opt = (object)[];
		if(empty($opt->sale))
			$opt->sale = (object)[];
		$opt->top = true;
		if(empty($opt->sort))
			$opt->sort = 'name asc';
		return $this->getList($opt);
	}

	protected function _select($select, $opt){
		parent::_select($select, $opt);
		if(! empty($opt->sale)){
			$cols = [
				'target'        =>'tour.target',
				'tour_minprice' => 'min(price)',
				'tour_count'    => 'count(*)',
			];
			$subselect = $this->model()->tour()->activeToursSubquery()
				->columns($cols)
				->group('target');
			if(! empty($opt->sale->type))
				$subselect->where('tour.type=?', $opt->sale->type);
			$select->join(['s'=>$subselect], 's.target = target.id', ['tour_minprice', 'tour_count']);
		}
	}

	public function getFilterTargets($filter){
		$db = $this->db();

		$sub = $this->model()->offer()->selectSaleOfferServices($filter);
		$select = $db->select()->distinct()
			->from('tour', ['target'])
			->join('service', 'tour.service = service.id and tour.type = service.type', [])
			->join(['s' => $sub], 's.service = tour.service', [])
			->where('service.status=?',ServiceModel::ACTIVE)
			->where('service.town=?',$filter->town)
			->where('tour.type=?', $filter->type);

		return $db->fetchCol($select);
	}

    public function set($id, $data) {
        parent::set($id, $data);
        $this->model()->media()->setType($data['img'], MediaModel::TYPE_TARGET);
    }

}

