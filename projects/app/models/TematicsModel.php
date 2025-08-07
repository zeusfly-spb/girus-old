<?php
/*
Тематики туров и экскурсий
*/
	
class TematicsModel extends Base_SimpleModel{

    // тип услуги
    const TOUR = 'tour';
    const EXCURSION  = 'excursion';
    static $TYPE = [
        self::TOUR => 'Тур',
        self::EXCURSION  => 'Экскурсия',
    ];
    
    public static function getTypes(){
        return self::$TYPE;
    }
    public static function getTypeName($type){
        return self::$TYPE[$type];
    }
    public static function isValidType($type){
        return isset(self::$TYPE[$type]);
    }


	public function __construct(){
		$this->table = 'tematics';
        $this->whereFields = ['id', 'service_type'];
	}

	protected function prepareObject($obj){
        $obj->_service_type = self::getTypeName($obj->service_type);
        ML::prepareFields($obj, ['name']);
        return $obj;
	}

    protected function prepareData($vals){

        $data = [];
        if(isset($vals['service_type'])){
            $data['service_type'] = $vals['service_type'];
            unset($vals['service_type']);
        }
        $category = json_decode($vals['category']);
        unset($data['category']);
        if(empty($category))
            throw new Base_ModelException('Необходимо указать категории');

        if(! empty($vals['name'])){
            $data['name'] = $vals['name']; 
            $name = json_decode($data['name']);
            $data['name_ru'] = $name->ru; 
        }

        return [$data, $category];
    }
    public function addTematics($vals){
        list($data, $categories) = $this->prepareData($vals);
        $db = $this->db();
        $db->beginTransaction();    
        try{
            $id = $this->model()->id()->nextval('tematics', $db);
            $data['id'] = $id;
            $db->insert('tematics', $data);
            $service_type = $data['service_type'];
            $this->_insertCategories($db, $service_type, $id, $categories);
            $db->commit();
            return $id;
        }catch(Exception $ex){
            $this->rollback($db, $ex);
        }   

    }
    public function upadateTematics($id, $vals){
        list($data, $categories) = $this->prepareData($vals);

        $db = $this->db();
        $db->beginTransaction();    
        try{
            $obj = $db->select()
                ->from('tematics')
                ->where('id=?', $id)
                ->query()
                ->fetch(Zend_Db::FETCH_OBJ);
            if(empty($obj))
                throw new Base_ModelException('Тематика не найдена');
            $service_type = $obj->service_type;



            $db->update('tematics', $data, $db->quoteInto('id=?', $id));
            $db->delete('category_tematics', $db->quoteInto('tematics=?', $id));
            $this->_insertCategories($db, $service_type, $id, $categories);
           
            $db->commit();
        }catch(Exception $ex){
            $this->rollback($db, $ex);
        }   
    }
    private function _insertCategories($db, $service_type, $tematics_id, array $categories){
        foreach($categories as $category_id)
            $db->insert('category_tematics', [
                'category' => $category_id, 
                'tematics' => $tematics_id, 
                'service_type' => $service_type
            ]);
    }

   
    public function joinCategory(array $tematics){
        if(empty($tematics)) return;
        $idx = [];
        foreach ($tematics as $l){
            $idx[$l->id] = $l;
            $l->_category = [];
        }

        $list = $this->db()
            ->select()
            ->from('category')
            ->join(
                'category_tematics',
                'category.id=category_tematics.category',
                ['tematics']
            )
            ->where('category_tematics.tematics in (?)', array_keys($idx))
            ->query()
            ->fetchAll(Zend_Db::FETCH_OBJ);
        foreach($list as $l){
            ML::prepareFields($l, ['name']);
            $idx[$l->tematics]->_category[] = $l;
        }

    }

    /*
    public function getIdNameList(){
        return $this->db()
            ->select()
            ->from('tematics', ['id', 'name'=>'name_ru'])
            ->order('id asc')
            ->query()
            ->fetchAll(Zend_Db::FETCH_OBJ);
    }
    */

}
