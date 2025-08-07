<?php
/*
Коллекции
*/
	
class CollectionModel extends Base_SimpleModel{

	const IMAGE_SIZE = ['default,targets' => [370, 620]]; // routing => [width, height]

	public function __construct(){
		$this->table = 'collection';
		$this->whereFields = ['id', 'top'];
		$this->sort = 'name_ru asc';
	}
	protected function prepareObject($obj){
		ML::prepareFields($obj, ['name']);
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
		if(! empty($vals['img']))
			$data['img'] = $vals['img'];
        return $data;
	}


	

}
