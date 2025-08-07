<?php
/** 
* Главный контроллер админки.
*/
class AdminController extends Base_AdminController{

	

	public function indexAction(){
		if(! $this->checkAuth())
			return;
	}

	public function countersAction(){
		$this->disableLayout();
		if(! $this->checkAuth())
			return;
		$this->view->counters = $this->model()->msg()->getCounters();
		#echo '<pre>';print_r($this->view->counters); die();
		
	}

	

	private function redirectHome(){
		$url = $this->urlHelper()->url([], 'admin');
		$this->_redirect($url);
	}

	public function logoutAction(){
		$this->auth->user = null; 
		$this->setNoRender();
		$this->goLocation('admin_login');
	}
	public function loginAction(){
		// польвзоатель уже авторизован -  на главную
		if($this->auth->user)
			return $this->redirectHome();

		$this->disableLayout();
		$form = new Base_Form();
		$url = $this->urlHelper()->url([], 'admin_login');
		$form->setAction($url);
		$form->addTextField('login', 'Логин')->setAttrib('autocomplete', 'login');
		$form->addPasswordField('password', 'Пароль')->setAttrib('autocomplete', 'password');
		$form->addSubmitButton('OK', 'OK');
		$this->view->form = $form;
		
		$r = $this->_request;
		if($r->isPost() &&  $form->isValid($r->getParams())){
			$login = $form->login->getValue();
			$passw = $form->password->getValue();
			try{
				// проверяем по базе
                /**
                 * @var AdminModel $admin_model
                 */
                $admin_model = $this->model()->admin();
                $user = $admin_model->login($login, $passw);
				// начинаем сессию
				$this->auth->user = $user;
				// редирект
				$this->setNoRender();
				$this->goLocation($user->passwdstart ? 'admin_passwd' : 'admin');
			}catch(Base_AuthException $ex){
				$error = $ex->getMessage();
				$form->addError($error);
			}
		}
	}

	public function passwdAction(){
		if(! $this->checkAuth())
			return;
		// польвзоатель уже авторизован -  на главную
		$user = $this->auth->user;

		$form = new Base_Form();
		$url = $this->urlHelper()->url([], 'admin_passwd');
		$form->setAction($url);
		$form->addPasswordField('password', 'Новый пароль')->setAttrib('autocomplete', null);
		$e = $form->addPasswordField('password2', 'Новый пароль ещё раз');
		$e->setAttrib('autocomplete', null);
		$e->addValidator(new Zend_Validate_Identical(['token' => 'password', 'strict' => false]));

		$form->addSubmitButton('OK', 'OK');
		$r = $this->_request;
		if($r->isPost() &&  $form->isValid($r->getParams())){
			$id = $this->auth->user->id;
			$passw = $form->password->getValue();
			$this->model()->admin()->changePassword($id, $passw);
			$this->redirectHome();
			return;
		}
		$this->view->form = $form;
	}

	public function errorAction(){
	}	

	public function testAction(){
		

		$this->setNoRender();
		echo 'TEST START<br>';
		echo '<pre>';
		try{
			$this->loadSeoFiles();
		}catch(Exception $ex){
			echo "\nERROR:";
			echo "<pre>$ex</pre>";
		}
		echo '</pre>';
		echo '<br>TEST COMPLETE';

	}
	private function loadSeoFiles(){
		$this->model()->seoSearch()->loadFiles();
	}
	private function set_collections_links(){
		$db = $this->model()->db();
		$list = $db->select()->from('collection')->query()->fetchAll(Zend_Db::FETCH_OBJ);
		foreach($list as $l){
			$link = Base_Translit::seolink($l->name_ru);
			echo $l->id.": ".$l->name_ru." => ".$link."<br>";
			$db->update('collection', ['link'=>$link], [$db->quoteInto('id=?', $l->id)]);
		}









	}
	
	
	private function test(){
		$sqls = [
		"CREATE TABLE `section` (
		  `id` int(11) NOT NULL,
		  `name_ru` varchar(256) NOT NULL,
		  `name` text NOT NULL,
		  PRIMARY KEY (`id`),
		  UNIQUE KEY `name` (`name_ru`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8",
		
		"INSERT INTO section (id, name_ru, name) VALUES(1, 'События', '{\"ru\":\"События\"}')",
		"INSERT INTO section (id, name_ru, name) VALUES(2, 'Partners', '{\"ru\":\"Partners\"}')",
		"insert into id values('section', 3)",
		"ALTER TABLE cms add column section integer not null",
		"UPDATE cms set section = 1",
		"ALTER TABLE cms ADD CONSTRAINT fk_section  FOREIGN KEY (section) REFERENCES section (id)"
		];
		$db = $this->model()->db();
		foreach($sqls as $sql){
			echo $sql."<br>";
			$db->query($sql);
		}
		



	}

	private function dump($list){
		if(empty($list)){
			echo "<p>empty result";
			return;
		}
		$keys  = array_keys((array)$list[0]);
		echo '<table>';
		echo '<tr>';
		foreach ($keys as $key) echo "<td>$key";
		foreach ($list  as $l){
			echo '<tr>';
			foreach ($keys as $key) echo "<td>".$l->$key;
			
		}
		echo "</table>";
		echo $this->css;
		$this->css = '';
		
	}
	private $css = "
		<style>
			body, td{
				font-family: sans-serif;
				font-size: 12px;
				color: #333;
			}
			table{border-collapse: collapse}
			td{
				border: 1px solid #ddd;
				padding: 5px 10px;
			}
		</style>
	";



	public function seolistAction(){
	    header("Content-Type: text/csv");
	    header("Content-Disposition: attachment; filename=seolist.csv");
		// Название направления Название тура Url
		$this->setNoRender();
		$db = $this->model()->db();
		$list = $db->select()
			->from('service', ['id'])
			->join('tour', 'tour.service = service.id', ['duration'])
			->join('target', 'tour.target = target.id', ['name'])
			->where("service.type ='tour'")
			->where("service.status ='active'")
			->query()
			->fetchAll(Zend_Db::FETCH_OBJ);
		//print_r($list);

		$base = "https://getinrussia.ru/ru/tour/";
		$csv = '';
		foreach($list as $l) {
			
			$name = str_replace('"','""', $l->name);
			
			$nights = $l->duration;
			$duration = Base_Talk::talkNumber(
				$nights + 1, 'день', 'дня', 'дней', 
				null,null,' ', false
			);
			if($nights)
				$duration .= ', '.Base_Talk::talkNumber(
					$nights, 'ночь', 'ночи', 'ночей', 
					null,null,' ', false
				);
			$url = $base.$l->id;
			$csv.= "\"$name\",\"$duration\",\"$url\"\n";
		}
		echo $csv;
	}
	
}


