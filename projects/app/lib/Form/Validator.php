<?php
class Form_Validator{
	public $msg;
	public $check;
	public function __construct($msg = 'form.error.invalid', $check){
		if($msg === null)
			throw new Exception();
		$this->msg = $msg;
		$this->check = $check;
	}
	public function validate($val){
		$check = $this->check;
		if(! $check($val))
			return $this->msg;
		return null;
	}
	public static function required($msg = 'form.error.required'){
		return new Form_Validator($msg, function($val){
			return mb_strlen($val) > 0;
		});
	}
    public static function requiredCheckbox($msg = 'form.error.required'){
        return new Form_Validator($msg, function($val){
            return intval($val) == 1;
        });
    }
	public static function inarray(array $list, $msg = 'form.error.invalid'){
		return new Form_Validator($msg, function($val) use($list){
			return in_array($val, $list);
		});
	}
	public static function minlen($minlen, $msg = 'form.error.minlen'){
		return new Form_Validator($msg, function($val) use($minlen){
			return mb_strlen($val) >= $minlen;
		});
	}
	public static function rex($rex, $msg = 'form.error.minlen'){
		return new Form_Validator($msg, function($val) use($rex){
			return preg_match($rex, $val);
		});
	}
	public static function password($msg = 'form.error.password'){
		$rex = '/^[~!@#\\$%\\^&\\*\\(\\)\\-_\\+=\\\\\/\\{\\}\\[\\].,\\?<>:;a-z0-9]+$/i';
		return self::rex($rex, $msg);
	}

}
