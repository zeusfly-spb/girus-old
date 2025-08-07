<?php
/**
Формы, связанные с авторизцией пользвоателя сайта

*/

class AuthFormBuilder{


	public static function auth($type){
		$forms = [
			'login' => self::login($type),
			'register' => self::register($type),
			'restore' => self::restore($type),
		];
		switch($type){
			case UserModel::CLIENT: $route = 'client_my'; break;
			case UserModel::PARTNER: $route = 'partner_my'; break;
			case UserModel::SELLER: $route = 'seller_my'; break;
			default:
				throw new Exception("Invalid type '$type'");
		}
		$uh = new Zend_View_Helper_Url();
		$back = $_GET['back'] ?? '';
		$url = $uh->url(['back' => $back], $route)."?back=".$back;
		foreach($forms as $key => $form){
			$form->hidden('type', $type);
			$form->action($url);
		}
		return (object)$forms;
	}

	public static function login($type){
		$form = new AuthForm();
		$form->renderer(new AuthFormRenderer());
		$form->order();
		$form->email();
		$form->password('password', L('auth-field-password'));
		$form->submit('LOGIN', L('auth-login-button'));
		return $form;
	}
	public static function restore($type){
		$form = new AuthForm();
		$form->renderer(new AuthFormRenderer());
		$form->hidden('order');
		$form->email();
		$form->submit('RESTORE',  L('auth-restore-button'));
		return $form;
	}
	public static function register($type){
		$form = new AuthForm();
		$form->renderer(new AuthFormRenderer());
		$form->order();
		$isOrg = ($type !=  UserModel::CLIENT);
		if($isOrg){
			$form->orgname();
			$form->inn();
		}
		$label = $isOrg ? L('auth-field-manager') :  L('auth-field-name');
		$form->name($label);
		$form->email();
		$form->phone();
		$form->password('password', L('auth-field-newpassword'))->autocomplete('off');
		$form->agree();
		$form->submit('REGISTER', L('auth-register-button'));
		return $form;
	}


	public static function profile(){
		$form = new AuthForm();
		$form->name(L('auth-field-name'));
		$form->phone();
		$form->submit('PROFILE', L('form-button-save'));
		return $form;
	}
	public static function org(){
		$form = new AuthForm();
		$form->orgname();
		$form->inn();
		$form->submit('ORG', L('form-button-save'));
		return $form;
	}

	public static function password(){
		$form = new AuthForm();
		$form->order();
		$form->password('password', L('auth-field-newpassword'))->required()->autocomplete('off');
		$form->password('password2', L('auth-field-repeatpassword'))->required()->autocomplete(null);
		$form->submit('PASSWORD', L('form-button-save'));
		return $form;
	}





}



class AuthForm extends Form{

	public function __construct(){
		parent::__construct();
		$this->method("post");


	}
	public function order(){
		return $this->hidden('order');
	}

	public function email(){
		return $this->text('email')
			->placeholder( L('auth-field-email'))
			->required()
			->autocomplete('email');
	}
	public function phone(){
		return $this->text('phone')
			->placeholder(L('auth-field-phone'))
			->required()
			->autocomplete('phone');
	}
	public function orgname(){
		return $this->text('orgname')
		->placeholder(L('auth-field-orgname'))
		->required();
	}
	public function inn(){
		return $this->text('inn')
			->placeholder(L('auth-field-inn'))
			->required();
	}
	public function name($label){
		return $this
			->text('name')
			->placeholder($label)->required();
	}

	public function password($name, $label = '', $value = ''){
		return parent::password($name, null, null)
			->placeholder($label)
			->required()
			//->minlen(6, L('services-tour-header'))
			//->matches('/^[a-z]+[0-9]+$/', 'латинские буквы, цифры, и знаки препинания')
			->autocomplete('password');
	}

    public function agree(){
        $uh = new Zend_View_Helper_Url();
        $url = $uh->url([], 'privacy');
        return $this
            ->checkbox('agree', str_replace('{URL}', $url, L('auth-field-agree')), false, '1', '0', true)
            ->required();
    }

}

class AuthFormRenderer extends Form_Renderer{

	public function __construct(array $opts = []){
		parent::__construct();
		$this->cssRowField = 'form-line';
		$this->cssRowSubmit = 'form-line-submit';
		$this->cssRowError = 'has-error';
		$this->cssLabel = '';
		$this->cssInput = 'form-control';
		$this->cssError = 'help-block';
		$this->cssSubmit = 'btn-split';
	}
	private $icons = [
		'name' => '/img/form-user.svg',
		'email' => '/img/form-email.svg',
		'password' => '/img/form-lock.svg',
		'phone' => '/img/form-phone.svg',
		'orgname' => '/img/form-org.svg',
		'inn' => '/img/form-inn.svg',
    ];

	public function decorateRow($field, $html){
		$name = $field->name;
		if(! isset($this->icons[$name]))
			return $html;
		return '<i><img src="'.$this->icons[$name].'"></i>'.$html;

	}
}
